<script setup>
import { onMounted, ref, watch } from 'vue';
import { Chart, registerables } from 'chart.js';
import GCard from '../GCard.vue';
import { computed } from 'vue';

Chart.register(...registerables);

const props = defineProps({
    data: {
        type: Array,
        required: true,
    },
    title: {
        type: String,
    },
    datasetLabel: {
        type: String,
    },
    yAxisTitle : {
        type: String,
    },
    chartTitle : {
        type: String,
    }
});

const chartRef = ref(null);
const barChartInstance = ref(null);

Chart.register(...registerables);

const chartData = ref({
    labels: [],
    datasets: [
        {
            label: props.datasetLabel,
            backgroundColor: 'rgba(54, 162, 235, 0.8)',
            data: [],
        },
    ],
});

const chartOptions = computed(() => ({
    responsive: false,
    maintainAspectRatio: true,
    scales: {
        x: {
            title: {
                display: !!props.chartTitle,
                text: props.chartTitle,
            },
        },
        y: {
            beginAtZero: true,
            title: {
                display: !!props.yAxisTitle,
                text: props.yAxisTitle,
            },
        },
    },
}));


watch(props.data, (newData) => {
    updateBarChart(newData);
});

onMounted(() => {
    updateBarChart(props.data);
});

const updateBarChart = (data) => {
    if (barChartInstance.value) {
        barChartInstance.value.destroy();
    }

    chartData.value.labels = data.map(item => item.ten);
    chartData.value.datasets[0].data = data.map(item => item.tong_gia_tri);

    const ctx = chartRef.value.getContext('2d');
    barChartInstance.value = new Chart(ctx, {
        type: 'bar',
        data: chartData.value,
        options: chartOptions.value,
    });
};
</script>

<template>
    <GCard>
        <h3 class="text-heading text-lg font-semibold mb-4">{{ title }}</h3>
        <canvas ref="chartRef" width="650" height="500"></canvas>
    </GCard>
</template>