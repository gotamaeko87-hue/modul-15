@extends('layouts.app')

@section('content')
    @include('default')

    <div class="container mb-5">
    <div class="border rounded-3 p-3 bg-white">
        <h5>Jumlah Karyawan per Kelompok Umur</h5>
        <div style="max-width: 400px; margin: 0 auto;">
            <canvas id="ageChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script type="module">
        new Chart(document.getElementById('ageChart'), {
    type: 'doughnut',
    data: {
        labels: @json($ageLabels),
        datasets: [{
            label: 'Jumlah Karyawan',
            data: @json($ageCounts)
        }]
    }
});
    </script>
@endpush
