<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class FeatureUsageExport implements FromCollection, WithHeadings, WithMapping
{
    protected $report;
    protected $features;

    public function __construct($report, $features)
    {
        $this->report = $report;
        $this->features = $features;
    }

    public function collection()
    {
        return collect($this->report);
    }

    public function map($row): array
    {
        $mappedData = [
            $row['company_id'],
            $row['company_name'],
            \Carbon\Carbon::parse($row['expired_date'])->format('Y-m-d'),
        ];

        // Loop through the features and add data to the row
        foreach ($this->features as $feature) {
            $countKey = $feature['label'] . '_count';
            $percentKey = $feature['label'] . '_percent';

            $mappedData[] = $row[$countKey] ?? 0;
            $mappedData[] = $row[$percentKey] ?? 0;
        }

        return $mappedData;
    }

    public function headings(): array
    {
        // Define the column headings
        $headings = [
            'ID',
            'Company Name',
            'Expire Date',
        ];

        // Add headings for each feature
        foreach ($this->features as $feature) {
            $headings[] = ucfirst(str_replace('_', ' ', $feature['label'])) . ' Count';
            $headings[] = ucfirst(str_replace('_', ' ', $feature['label'])) . ' Percent';
        }

        return $headings;
    }
}
