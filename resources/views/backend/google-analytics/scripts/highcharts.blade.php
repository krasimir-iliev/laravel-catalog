<script type="module">
    window.createChart = function(data) {
        Highcharts.chart('area-visitors-and-pageviews', {
            accessibility: {
                enabled: false,
            },
            xAxis: {
                categories: JSON.parse(data.date),
            },
            yAxis: [{
                title: {
                    text: @json(__('Visitors')),
                },
            }, {
                title: {
                    text: @json(__('Page Views')),
                },
                opposite: true,
            }],
            series: [{
                name: @json(__('Visitors')),
                data: JSON.parse(data.visitors),
            }, {
                name: @json(__('Page Views')),
                data: JSON.parse(data.pageviews),
            }],
        });
    };
</script>
