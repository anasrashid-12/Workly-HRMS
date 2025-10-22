<?php

namespace App\Actions\Auth;

use App\Models\Plan;
use App\Models\User;
use App\Models\Tenant;
use App\Enums\UserStatus;
use App\Helpers\IpHelper;
use App\Enums\TenantStatus;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Support\ValidateInput;
use App\Actions\Saas\SwitchDatabase;
use Illuminate\Validation\ValidationException;
use App\Jobs\Notifications\SendOTPNotification;
use Illuminate\Foundation\Auth\ThrottlesLogins;

class GenericLogin
{

  use ThrottlesLogins, ValidateInput;

  public function execute($request)
  {
    //Find the tenant
    $tenant = $this->checkTenant($request);
    $this->checkTenantEmailOtpLogin($tenant);

    $user = $this->checkUser($tenant, $request);

    $this->sendEmailOtp($tenant, $user);
  }

  public function confirmOtp($request)
  {
    $tenant = $this->checkTenant($request);
    $user = $this->checkUser($tenant, $request);

    $this->switchDatabase($tenant->database);

    $code = $request->input('otp');
    $cachedCode = cache()->get($this->getCacheKey($tenant, $user));

    if ($code != $cachedCode) {
      throw ValidationException::withMessages(['message' => trans('auth.login.errors.invalid_otp')]);
    }

    $this->switchDatabase('landlord');

    $url =  $this->getLoginUrl($tenant, $user);
    // If the OTP is valid, log the user in
    return [
      'message' => trans('auth.login.messages.otp_verified'),
      'login_url' => $url,
    ];
  }

  protected function sendEmailOtp($tenant, $user)
  {
    $code = rand(100000, 999999);
    $this->switchDatabase($tenant->database);
    SendOTPNotification::dispatchSync([
      'user_id' => $user->id,
      'code' => $code,
      'token_lifetime' => $this->getTenantConfig($tenant, 'auth.otp_login_lifetime', 10),
      'type' => ['mail'],
      'tenant_database' => $tenant->database,
    ]);
    logger("OTP sent to user ID: {$user->id} with code: {$code}");
    $this->switchDatabase('landlord');
    cache([$this->getCacheKey($tenant, $user) => $code], $this->getTenantConfig($tenant, 'auth.otp_login_lifetime', 10) * 60);
  }

  protected function getLoginUrl($tenant, $user): string
  {
    if (in_array($tenant->status, [TenantStatus::PENDING])) {
      throw ValidationException::withMessages(['message' => trans('tenant.errors.account_status', ['attribute' => trans('tenant.statuses.' . $tenant->status->value)])]);
    }

    $domainName = Arr::get(parse_url(config('app.url')), 'host');

    $subdomain = 'https://' . $tenant->domain . '.' . $domainName;

    $token = (string) Str::uuid();
    $tenant->setMeta([
      $token . "_generic_login_data" => [
        'login_token' => $token,
        'user_id' => $user->id,
        'login_token_expires_at' => now()->addMinutes(10)->toDateTimeString(),
      ]
    ]);
    $tenant->save();

    if ($tenant->custom_domain) {
      $url = Str::startsWith('https', $tenant->custom_domain) ? $tenant->custom_domain : 'https://' . $tenant->custom_domain;
      return $url . '/generic-login-as-link?token=' . $token;
    }
    return $subdomain . '/generic-login-as-link?token=' . $token;
  }

  protected function checkTenant($request)
  {
    $subdomain = $request->input('domain');


    $tenant = Tenant::query()
      ->withActivePlanId()
      ->when($subdomain, function ($q) use ($subdomain) {
        $q->where('domain', $subdomain);
      })
      // ->when(! $subdomain, function ($q) use ($domainName) {
      //   $q->whereNotNull('custom_domain')->where('custom_domain', $domainName);
      // })
      ->first();

    if (! $tenant) {
      throw ValidationException::withMessages(['message' => trans('tenant.404')]);
    }

    if (! in_array($tenant->status->value, TenantStatus::getKeys())) {
      throw ValidationException::withMessages(['message' => trans('tenant.errors.invalid_account_status')]);
    }

    if (in_array($tenant->status, [TenantStatus::SUSPENDED, TenantStatus::TERMINATED])) {
      throw ValidationException::withMessages(['message' => trans('tenant.errors.account_status', ['attribute' => trans('tenant.statuses.' . $tenant->status->value)])]);
    }

    if ($tenant->is_trial && $tenant->getMeta('trial_ends_at') < today()->toDateString()) {
      $tenant->is_trial = 0;
      $tenant->save();
    }


    if (! $tenant->is_trial && $tenant->expiry_date->value && $tenant->expiry_date->value < today()->toDateString()) {
      $isExpired = true;
    }

    // Check limit before switching plan carefully
    if ($tenant->active_plan_id && $tenant->active_plan_id != $tenant->plan_id) {
      $tenant->plan_id = $tenant->active_plan_id;
      $tenant->save();
    }

    $plan = Plan::find($tenant->plan_id);

    if ($plan->getFeature('is_free')) {
      $isExpired = false;
    }

    if ($tenant->status == TenantStatus::RUNNING && $isExpired) {
      $tenant->status = TenantStatus::EXPIRED;
      $tenant->save();
    }

    if ($tenant->status == TenantStatus::EXPIRED && ! $isExpired) {
      $tenant->status = TenantStatus::RUNNING;
      $tenant->save();
    }
    return $tenant;
  }

  protected function checkUser($tenant, $request): User
  {
    $this->switchDatabase($tenant->database);

    try {
      $user = \App\Models\User::with('permissions')->where('email', $request->input('email'))->first();

      if (! $user) {
        throw ValidationException::withMessages(['message' => trans('auth.login.errors.invalid_credentials')]);
      }

      if ($user->is_default) {
        return $user;
      }

      if (! $user->hasPermissionTo('login:action')) {
        throw ValidationException::withMessages(['message' => trans('auth.login.errors.permission_disabled')]);
      }

      if ($user->status != UserStatus::ACTIVATED) {
        throw ValidationException::withMessages(['email' => __('auth.login.errors.invalid_status.' . $user->status->value)]);
      }

      return $user;
    } finally {
      $this->switchDatabase('landlord');
    }
  }

  protected function checkTenantEmailOtpLogin($tenant)
  {
    if (!$this->getTenantConfig($tenant, 'auth.enable_email_otp_login')) {
      throw ValidationException::withMessages(['message' => trans('auth.login.errors.otp_login_disabled')]);
    }
  }

  protected function getTenantConfig($tenant, $option = null)
  {
    $this->switchDatabase($tenant->database);
    $config = \App\Models\Config\Config::all()->pluck('value', 'name')->all();
    $this->switchDatabase('landlord');
    return $option ? Arr::get($config, $option) : $config;
  }

  protected function switchDatabase($database = 'landlord')
  {
    (new SwitchDatabase)->execute($database);
  }

  private function getCacheKey($tenant, $user): string
  {
    return 'tenant_' . $tenant->id . '_otp_email_' . $user->id . '|' . IpHelper::getClientIp();
  }
}
