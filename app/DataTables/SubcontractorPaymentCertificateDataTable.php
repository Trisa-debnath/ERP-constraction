<?php

namespace App\DataTables;

use App\Models\SubcontractorPaymentCertificate;
use Illuminate\Support\HtmlString;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SubcontractorPaymentCertificateDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('certificate', fn (SubcontractorPaymentCertificate $c): string => $this->certificateColumn($c))
            ->addColumn('subcontractor_text', fn (SubcontractorPaymentCertificate $c): string => e($c->contract?->subcontractor?->name ?: '—'))
            ->addColumn('percent_text', fn (SubcontractorPaymentCertificate $c): string => number_format((float) $c->work_done_percent, 2).'%')
            ->addColumn('net_text', fn (SubcontractorPaymentCertificate $c): string => number_format((float) $c->net_payable, 2))
            ->addColumn('status_badge', fn (SubcontractorPaymentCertificate $c): string => $this->statusBadge($c->status?->value ?? $c->status))
            ->addColumn('actions', fn (SubcontractorPaymentCertificate $c): string => $this->actions($c))
            ->rawColumns(['certificate', 'status_badge', 'actions']);
    }

    public function query(SubcontractorPaymentCertificate $model)
    {
        return $model->newQuery()
            ->with(['contract.subcontractor'])
            ->when($this->stringInput('filter_search') !== '', function ($query) {
                $search = $this->stringInput('filter_search');

                $query->where(function ($builder) use ($search) {
                    $builder->where('certificate_number', 'like', "%{$search}%")
                        ->orWhereHas('contract.subcontractor', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($this->stringInput('filter_status') !== '', fn ($query) => $query->where('status', $this->stringInput('filter_status')))
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('SubcontractorCertificatesTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.subcontractors.certificates.index'),
                'data' => 'function(d) {
                    const filters = window.subcontractorCertificateFilters || {};
                    d.filter_search = filters.search || "";
                    d.filter_status = filters.status || "";
                }',
            ])
            ->parameters($this->parameters(__('No payment certificates found.')));
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->orderable(false)->searchable(false)->width(40),
            Column::computed('certificate')->title(__('Certificate'))->orderable(false)->searchable(false),
            Column::computed('subcontractor_text')->title(__('Subcontractor'))->orderable(false)->searchable(false),
            Column::computed('percent_text')->title(__('Work %'))->orderable(false)->searchable(false),
            Column::computed('net_text')->title(__('Net Payable'))->orderable(false)->searchable(false),
            Column::computed('status_badge')->title(__('Status'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Action'))->orderable(false)->searchable(false)->addClass('text-right'),
        ];
    }

    private function certificateColumn(SubcontractorPaymentCertificate $c): string
    {
        return new HtmlString(
            '<div class="font-semibold text-[#0F172A]">'.e($c->certificate_number).'</div>'.
            '<div class="text-[#8D9BAD]">'.e($c->contract?->contract_number ?: '').'</div>'
        );
    }

    private function statusBadge(?string $status): string
    {
        [$bg, $text] = match ($status) {
            'approved' => ['bg-[#EFF6FF]', 'text-[#2563EB]'],
            'paid' => ['bg-[#ECFDF5]', 'text-[#059669]'],
            'submitted' => ['bg-[#FEFCE8]', 'text-[#CA8A04]'],
            'rejected' => ['bg-[#FEF2F2]', 'text-[#DC2626]'],
            'cancelled' => ['bg-[#F1F5F9]', 'text-[#64748B]'],
            default => ['bg-[#FFFBEB]', 'text-[#D97706]'],
        };

        return '<span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold '.$bg.' '.$text.'">'.e($this->label($status)).'</span>';
    }

    private function actions(SubcontractorPaymentCertificate $c): string
    {
        $links = [];

        if (auth()->user()?->can('admin.subcontractors.certificates.show')) {
            $links[] = '<a href="'.e(route('admin.subcontractors.certificates.show', $c)).'" class="text-[#0EA5E9] font-medium">'.e(__('View')).'</a>';
        }

        $status = $c->status?->value ?? $c->status;

        if (in_array($status, ['draft', 'rejected'], true) && auth()->user()?->can('admin.subcontractors.certificates.update')) {
            $links[] = '<a href="'.e(route('admin.subcontractors.certificates.edit', $c)).'" class="text-[#F59E0B] font-medium">'.e(__('Edit')).'</a>';
        }

        return $links === [] ? '—' : implode(' <span class="text-[#E2E6EA]">|</span> ', $links);
    }

    private function label(?string $value): string
    {
        return $value ? ucwords(str_replace('_', ' ', $value)) : '—';
    }

    private function parameters(string $emptyTable): array
    {
        return [
            'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
            'language' => [
                'lengthMenu' => 'Show _MENU_ entries',
                'search' => '',
                'searchPlaceholder' => 'Search...',
                'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                'infoEmpty' => 'No entries to show',
                'infoFiltered' => '(filtered from _MAX_ total entries)',
                'emptyTable' => $emptyTable,
                'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
            ],
            'responsive' => true,
            'autoWidth' => false,
            'order' => [],
        ];
    }

    private function stringInput(string $key): string
    {
        $value = request()->input($key);

        return is_scalar($value) ? trim((string) $value) : '';
    }
}
