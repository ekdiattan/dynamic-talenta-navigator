<?php
namespace App\Modules\Todo\Exports;

use App\Modules\Todo\Models\Todo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class TodoExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Todo::query();

        if (!empty($this->filters['title'])) {
            $query->where('title', 'like', '%'. $this->filters['title'] .'%');
        }
        if (!empty($this->filters['assignee'])) {
            $query->whereIn('assignee', explode(',', $this->filters['assignee']));
        }
        if (!empty($this->filters['start']) && !empty($this->filters['end'])) {
            $query->whereBetween('due_date', [$this->filters['start'], $this->filters['end']]);
        }
        if (!empty($this->filters['min']) && !empty($this->filters['max'])) {
            $query->whereBetween('time_tracked', [$this->filters['min'], $this->filters['max']]);
        }
        if (!empty($this->filters['status'])) {
            $query->whereIn('status', explode(',', $this->filters['status']));
        }
        if (!empty($this->filters['priority'])) {
            $query->whereIn('priority', explode(',', $this->filters['priority']));
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Title',
            'Assignee', 
            'Due Date',
            'Time Tracked',
            'Status',
            'Priority',
        ];
    }

    public function map($todo): array
    {
        return [
            $todo->title,
            $todo->assignee,
            $todo->due_date,
            $todo->time_tracked,
            $todo->status,
            $todo->priority,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();

                $sheet->setCellValue('A'.($lastRow+1), 'Total Todos:');
                $sheet->setCellValue('B'.($lastRow+1), '=COUNTA(A2:A'.$lastRow.')');

                $sheet->setCellValue('D'.($lastRow+1), 'Total Time Tracked:');
                $sheet->setCellValue('E'.($lastRow+1), '=SUM(D2:D'.$lastRow.')');
            },
        ];
    }
}
