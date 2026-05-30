<x-filament::section>
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                <p class="text-sm text-gray-500">Periode: {{ $period }}</p>
            </div>
            <div class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                Dicetak: {{ $generated_at }}
            </div>
        </div>

        @isset($narrative)
            <div class="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-700">
                {{ $narrative }}
            </div>
        @endisset

        @foreach ($sections ?? [['title' => null, 'columns' => $columns, 'rows' => $rows]] as $section)
            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                @if ($section['title'])
                    <div class="border-b border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800">
                        {{ $section['title'] }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach ($section['columns'] as $column)
                                    <th class="whitespace-nowrap px-3 py-3 text-left font-semibold text-slate-600">{{ $column }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($section['rows'] as $row)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    @foreach ($row as $cell)
                                        <td class="px-3 py-3 align-top text-slate-700">{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($section['columns']) }}" class="px-3 py-8 text-center text-slate-500">
                                        Tidak ada data untuk periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
</x-filament::section>
