<?php

declare(strict_types=1);

namespace TypiCMS\Modules\Partners\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use TypiCMS\Modules\Core\Exports\EscapesFormulas;
use TypiCMS\Modules\Core\Filters\FilterOr;
use TypiCMS\Modules\Partners\Models\Partner;

/**
 * @implements WithMapping<Partner>
 */
class Export implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping, WithStrictNullComparison
{
    use EscapesFormulas;

    /** @return Collection<int, Partner> */
    public function collection(): Collection
    {
        return QueryBuilder::for(Partner::class)
            ->allowedSorts('status_translated', 'position', 'title_translated')
            ->allowedFilters(
                AllowedFilter::custom('title', new FilterOr),
            )
            ->get();
    }

    /**
     * @param  Partner  $row
     * @return array<int, mixed>
     */
    public function map(mixed $row): array
    {
        return [
            $row->created_at ? Date::dateTimeToExcel($row->created_at) : null,
            $row->updated_at ? Date::dateTimeToExcel($row->updated_at) : null,
            $row->status,
            $row->homepage,
            $row->position,
            $this->escapeFormula($row->website),
            $this->escapeFormula($row->title),
            $this->escapeFormula($row->summary),
            $this->escapeFormula($row->body),
        ];
    }

    /** @return array<int, string> */
    public function headings(): array
    {
        return [
            __('Created at'),
            __('Updated at'),
            __('Published'),
            __('Homepage'),
            __('Position'),
            __('Website'),
            __('Title'),
            __('Summary'),
            __('Body'),
        ];
    }

    /** @return array<string, string> */
    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_DATE_DATETIME,
            'B' => NumberFormat::FORMAT_DATE_DATETIME,
        ];
    }
}
