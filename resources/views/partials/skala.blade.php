<div class="overflow-x-auto"><table class="w-full">
    <thead><tr><th class="th">Nilai huruf</th><th class="th">Bobot nilai (mutu)</th><th class="th">Rentang nilai angka</th><th class="th">Sebutan</th></tr></thead>
    <tbody>
    @foreach (\App\Support\Rumus::SKALA as [$min, $h, $mutu, $sebutan, $rentang])
        <tr><td class="td font-semibold">{{ $h }}</td><td class="td">{{ fmt($mutu, 1) }}</td><td class="td">{{ $rentang }}</td><td class="td">{{ $sebutan }}</td></tr>
    @endforeach
    </tbody>
</table></div>
