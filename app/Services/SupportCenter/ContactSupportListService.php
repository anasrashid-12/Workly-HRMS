<?php

namespace App\Services\SupportCenter;

use App\Contracts\ListGenerator;
use App\Http\Resources\SupportCenter\ContactSupportResource;
use App\Models\SupportCenter\ContactSupport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ContactSupportListService extends ListGenerator
{
    protected $allowedSorts = ['created_at', 'title', 'message', 'type'];

    protected $defaultSort = 'created_at';

    protected $defaultOrder = 'desc';

    public function getHeaders(): array
    {
        $headers = [
            [
                'key' => 'title',
                'label' => trans('supportCenter.contact.props.title'),
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'key' => 'submittedBy',
                'label' => trans('supportCenter.contact.props.submitted_by'),
                'sortable' => false,
                'visibility' => true,
            ],
            [
                'key' => 'type',
                'label' => trans('supportCenter.contact.props.priority'),
                'sortable' => true,
                'visibility' => true,
            ],
            [
                'key' => 'message',
                'label' => trans('supportCenter.contact.props.message'),
                'sortable' => false,
                'visibility' => true,
            ],
            [
                'key' => 'status',
                'label' => trans('supportCenter.contact.props.status'),
                'sortable' => false,
                'visibility' => true,
            ],
            [
                'key' => 'createdAt',
                'label' => trans('general.created_at'),
                'print_label' => 'created_at.formatted',
                'sortable' => true,
                'visibility' => true,
            ],
        ];

        if (request()->ajax()) {
            $headers[] = $this->actionHeader;
        }

        return $headers;
    }

    public function filter(Request $request): Builder
    {
        $query = ContactSupport::query()
            ->with(['messages', 'tenant'])
            ->filter([
                'App\QueryFilters\LikeMatch:title',
                'App\QueryFilters\LikeMatch:type',
                'App\QueryFilters\LikeMatch:status',
                'App\QueryFilters\UuidMatch',
            ]);

        return $query;
    }

    public function paginate(Request $request): AnonymousResourceCollection
    {
        return ContactSupportResource::collection($this->filter($request)
            ->orderBy($this->getSort(), $this->getOrder())
            ->paginate((int) $this->getPageLength(), ['*'], 'current_page'))
            ->additional([
                'headers' => $this->getHeaders(),
                'meta' => [
                    'allowed_sorts' => $this->allowedSorts,
                    'default_sort' => $this->defaultSort,
                    'default_order' => $this->defaultOrder,
                ],
            ]);
    }

    public function list(Request $request): AnonymousResourceCollection
    {
        return $this->paginate($request);
    }
}
