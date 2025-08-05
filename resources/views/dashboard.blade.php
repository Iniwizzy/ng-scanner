@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-2 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-8">
        <x-stat-card title="Total Plans" value="10" color="red" />
        <x-stat-card title="Active Plans" value="10" color="yellow" />
        <x-stat-card title="Pending Plans" value="10" color="blue" />
        <x-stat-card title="Completed" value="10" color="green" />
        <x-stat-card title="Revenue" value="10" color="purple" />
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm mt-6">
        <h3 class="font-bold text-gray-700">Monthly Performance</h3>
        <div id="monthly-performance-chart"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-10 gap-6 mt-6">
        <div class="bg-white p-6 rounded-lg shadow-sm xl:col-span-3">
            <div class="flex items-center gap-2 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <h3 class="font-bold text-gray-700">Performance Gauge</h3>
            </div>
            <div id="performance-gauge-chart"></div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm xl:col-span-4">
            <div class="flex items-center gap-2 mb-2">
                <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a1 1 0 011-1h14a1 1 0 110 2H3a1 1 0 01-1-1z"></path></svg>
                <h3 class="font-bold text-gray-700">Category Analysis</h3>
            </div>
            <div id="category-analysis-chart"></div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm xl:col-span-3">
            <div class="flex items-center gap-2 mb-2">
                <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 4a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                <h3 class="font-bold text-gray-700">Distribution</h3>
            </div>
            <div id="distribution-chart"></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Monthly Performance Chart
    const monthlyPerformanceOptions = {
      series: [{
        name: 'Performance',
        data: [42, 85, 55, 65, 90, 10, 20, 10, 55, 85, 35]
      }],
      chart: {
        height: 350,
        type: 'bar',
        toolbar: { show: false }
      },
      colors: [
        function({ value }) {
          if (value > 70) return '#f97316';
          else return '#22c55e';
        }
      ],
      plotOptions: { bar: { columnWidth: '60%', distributed: true, borderRadius: 4 } },
      dataLabels: { enabled: false },
      legend: { show: false },
      xaxis: {
        categories: ['07:30', '08:30', '09:30', '10:30', '11:30', '12:45', '13:45', '14:45', '15:45', '16:15', '17:15'],
        labels: { style: { colors: '#6b7280', fontSize: '12px' } }
      },
      yaxis: {
        labels: { style: { colors: '#6b7280', fontSize: '12px' } }
      },
      grid: {
        borderColor: '#f1f5f9',
        strokeDashArray: 3
      }
    };
    const monthlyPerformanceChart = new ApexCharts(document.querySelector("#monthly-performance-chart"), monthlyPerformanceOptions);
    monthlyPerformanceChart.render();

    // Performance Gauge Chart
    const performanceGaugeOptions = {
        series: [35],
        chart: {
            height: 250,
            type: 'radialBar',
            offsetY: -10
        },
        plotOptions: {
            radialBar: {
                startAngle: -135,
                endAngle: 135,
                hollow: {
                    margin: 0,
                    size: '70%',
                    background: '#fff',
                },
                track: {
                    background: '#e5e7eb',
                    strokeWidth: '67%',
                    margin: 0, 
                },
                dataLabels: {
                    show: true,
                    name: {
                        offsetY: 40,
                        show: true,
                        color: '#6b7280',
                        fontSize: '17px',
                        formatter: function () {
                            return 'Lorem'
                        }
                    },
                    value: {
                        formatter: function() {
                            return "OFF";
                        },
                        color: '#111827',
                        fontSize: '36px',
                        fontWeight: 'bold',
                        show: true,
                        offsetY: -10,
                    }
                }
            }
        },
        fill: { colors: ['#f43f5e'] },
        stroke: { lineCap: 'round' },
        labels: [''],
    };
    const performanceGaugeChart = new ApexCharts(document.querySelector("#performance-gauge-chart"), performanceGaugeOptions);
    performanceGaugeChart.render();

    // Category Analysis Chart
    const categoryAnalysisOptions = {
        series: [{
            data: [100, 60, 70]
        }],
        chart: {
            type: 'bar',
            height: 200,
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                horizontal: true,
                barHeight: '60%',
                borderRadius: 6,
                distributed: true // penting!
            }
        },
        colors: ['#3b82f6', '#34d399', '#f472b6'],
        dataLabels: { enabled: false },
        xaxis: {
            categories: ['PER', 'QR', 'AR'],
            labels: { style: { colors: '#6b7280', fontWeight: 500 } },
            axisBorder: { show: false },
            axisTicks: { show: false },
        },
        yaxis: {
            labels: { style: { colors: '#6b7280', fontWeight: 500 } }
        },
        grid: {
            xaxis: { lines: { show: true } },
            yaxis: { lines: { show: false } },
            borderColor: '#f1f5f9',
            strokeDashArray: 3
        },
        legend: { show: false }
    };
    const categoryAnalysisChart = new ApexCharts(document.querySelector("#category-analysis-chart"), categoryAnalysisOptions);
    categoryAnalysisChart.render();

    // Distribution Chart
    const distributionOptions = {
        series: [44, 55, 30],
        chart: {
          type: 'donut',
          height: 220
        },
        colors: ['#3b82f6', '#f59e0b', '#22c55e'],
        dataLabels: { enabled: false },
        plotOptions: {
            pie: {
                donut: {
                    labels: { show: false }
                }
            }
        },
        legend: {
            position: 'bottom',
            horizontalAlign: 'center',
            markers: {
                width: 12,
                height: 12,
                radius: 12,
            },
            itemMargin: {
                horizontal: 20,
            }
        },
        labels: ['Active', 'Pending', 'Completed'],
        responsive: [{
          breakpoint: 480,
          options: {
            chart: {
              width: 200
            },
            legend: {
              position: 'bottom'
            }
          }
        }]
    };
    const distributionChart = new ApexCharts(document.querySelector("#distribution-chart"), distributionOptions);
    distributionChart.render();
});
</script>
@endpush
@endsection