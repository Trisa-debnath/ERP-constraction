<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ActivityLogDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()->eloquent($query)
            ->addIndexColumn()
            ->addColumn('created_at_display', fn (Activity $activity): string => $activity->created_at?->format('d M Y, H:i') ?? '—')
            ->addColumn('actor', function (Activity $activity): string {
                $name = e($activity->causer?->name ?? __('System'));
                $email = e($activity->causer?->email ?? '');

                if ($email === '') {
                    return '<div class="text-[#0F1B2D] font-semibold">'.$name.'</div>';
                }

                return '<div class="text-[#0F1B2D] font-semibold">'.$name.'</div><div class="text-xs text-[#8D9BAD] mt-1">'.$email.'</div>';
            })
            ->addColumn('description_preview', function (Activity $activity): string {
                $description = e($activity->description);
                $subject = $this->subjectLabel($activity);

                return '<div class="text-[#4A5568]">'.Str::limit($description, 90).'</div>'
                    .'<div class="text-xs text-[#8D9BAD] mt-1">'.$subject.'</div>';
            })
            ->addColumn('event_badge', function (Activity $activity): string {
                $event = $activity->event ?: 'system';
                $label = e(Str::headline($event));

                return '<span class="inline-flex items-center rounded-full bg-[#FFF4E6] px-3 py-1 text-xs font-semibold text-[#C2410C]">'.$label.'</span>';
            })
            ->addColumn('actions', function (Activity $activity): string {
                if (! auth()->user()?->can('admin.activity-logs.show')) {
                    return '—';
                }

                $url = route('admin.activity-logs.show', $activity);

                return '<a href="'.$url.'" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E2E6EA] text-[#2563EB] transition hover:border-[#2563EB] hover:bg-[#EFF6FF]">'
                    .'<i class="fas fa-eye text-xs"></i>'
                    .'</a>';
            })
            ->rawColumns(['actor', 'description_preview', 'event_badge', 'actions'])
            ->filter(function (Builder $query) {
                $search = request('search')['value'] ?? '';

                if (! is_string($search) || trim($search) === '') {
                    return;
                }

                $search = trim($search);

                $query->where(function (Builder $builder) use ($search) {
                    $builder->where('description', 'like', "%{$search}%")
                        ->orWhere('event', 'like', "%{$search}%")
                        ->orWhere('subject_type', 'like', "%{$search}%")
                        ->orWhere('log_name', 'like', "%{$search}%")
                        ->orWhereHas('causer', function (Builder $causerQuery) use ($search) {
                            $causerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            });
    }

    public function query(Activity $model): Builder
    {
        return $model->newQuery()
            ->select('activity_log.*')
            ->with('causer')
            ->latest();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('ActivityLogTable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->ajax([
                'url' => route('admin.activity-logs.index'),
            ])
            ->orderBy(1, 'desc')
            ->parameters([
                'dom' => "<'dt-top-row'<'dt-length'l><'dt-filter'f>>tr<'dt-bottom-row'<'dt-info'i><'dt-pagination'p>>",
                'language' => [
                    'lengthMenu' => 'Show _MENU_ entries',
                    'search' => '',
                    'searchPlaceholder' => 'Search actor, description, event...',
                    'info' => 'Showing _START_ to _END_ of _TOTAL_ entries',
                    'infoEmpty' => 'No entries to show',
                    'infoFiltered' => '(filtered from _MAX_ total entries)',
                    'emptyTable' => __('No activity recorded yet.'),
                    'zeroRecords' => __('No matching activity found.'),
                    'paginate' => ['first' => '«', 'last' => '»', 'next' => '›', 'previous' => '‹'],
                ],
                'responsive' => true,
                'autoWidth' => false,
            ]);
    }

    protected function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')->title('#')->width(40)->orderable(false)->searchable(false),
            Column::computed('created_at_display')->title(__('When'))->orderable(false)->searchable(false),
            Column::computed('actor')->title(__('Actor'))->orderable(false)->searchable(false),
            Column::computed('description_preview')->title(__('Description'))->orderable(false)->searchable(false),
            Column::computed('event_badge')->title(__('Event'))->orderable(false)->searchable(false),
            Column::computed('actions')->title(__('Actions'))->orderable(false)->searchable(false),
        ];
    }

    private function subjectLabel(Activity $activity): string
    {
        if (! $activity->subject_type) {
            return __('Subject: System');
        }

        $subject = class_basename($activity->subject_type);
        $subjectId = $activity->subject_id ? ' #'.$activity->subject_id : '';

        return e(__('Subject: :subject:id', [
            'subject' => Str::headline($subject),
            'id' => $subjectId,
        ]));
    }
}
