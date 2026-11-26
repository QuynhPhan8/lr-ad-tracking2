<script setup>
import { onMounted, ref, watch } from 'vue';
import { Chart, registerables } from 'chart.js';
import GCard from '../GCard.vue';

Chart.register(...registerables);

const props = defineProps({
    data: {
        type: Array,
        required: true,
    },
    title: {
        type: String,
    }
});

const chartRef = ref(null);
const chartInstance = ref(null);

// Hàm xử lý dữ liệu đầu vào => labels + values cho đủ 12 tháng
function buildChartDataFromRaw(rawData) {
    const fullMonthLabels = [
        "Tháng 1", "Tháng 2", "Tháng 3", "Tháng 4", "Tháng 5", "Tháng 6",
        "Tháng 7", "Tháng 8", "Tháng 9", "Tháng 10", "Tháng 11", "Tháng 12"
    ];

    const revenueMap = {};
    rawData.forEach(item => {
        revenueMap[item.month] = item.tong_cuoc_ban;
    });

    const values = Array.from({ length: 12 }, (_, i) => revenueMap[i + 1] || 0);

    return {
        labels: fullMonthLabels,
        datasets: [
            {
                label: 'Tổng doanh thu theo tháng',
                data: values,
                fill: true,
                backgroundColor: 'rgba(255, 176, 193, 0.3)',
                borderColor: 'rgba(255, 106, 138, 1)',
                tension: 0.3,
            }
        ]
    };
}

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    scales: {
        y: {
            beginAtZero: true,
            title: {
                display: true,
                text: 'Doanh thu (VNĐ)',
            },
        },
        x: {
            title: {
                display: true,
                text: 'Tháng',
            },
        },
    },
};
const renderChart = (rawData) => {
    const chartData = buildChartDataFromRaw(rawData);

    if (chartInstance.value) {
        chartInstance.value.destroy();
    }

    const ctx = chartRef.value.getContext('2d');
    chartInstance.value = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,   // Tháng
            datasets: chartData.datasets // Dữ liệu doanh thu
        },
        options: chartOptions.value,
    });
};

onMounted(() => {
    renderChart(props.data);
});

watch(() => props.data, (newData) => {
    renderChart(newData);
});
</script>

<template>
    <GCard>
        <h3 class="text-lg font-semibold mb-4 text-heading">{{ title }}</h3>
        <canvas ref="chartRef" width="550" height="250"></canvas>
    </GCard>

</template>