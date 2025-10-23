<?php

namespace App\Actions\Saas;

use Illuminate\Support\Facades\DB;

class SwitchDatabase
{
  public function execute($database = 'landlord')
  {
    if ($database === 'landlord') {
      return $this->toLandLord();
    } else {
      return $this->toTenant($database);
    }
  }

  protected function toLandLord()
  {
    config([
      'database.connections.tenant.database' => null,
    ]);

    DB::disconnect('tenant');
    DB::setDefaultConnection('landlord');
  }

  protected function toTenant($database)
  {
    config([
      'database.connections.tenant.database' => $database,
    ]);

    DB::disconnect('landlord');
    DB::setDefaultConnection('tenant');
  }
}
