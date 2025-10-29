!(function () {
    let e, o, r, s, a;
    s = (isDarkStyle
        ? ((e = config.colors_dark.cardColor), (o = config.colors_dark.headingColor), (r = config.colors_dark.textMuted), (a = config.colors_dark.bodyColor), config.colors_dark)
        : ((e = config.colors.cardColor), (o = config.colors.headingColor), (r = config.colors.textMuted), (a = config.colors.bodyColor), config.colors)
    ).borderColor;
    const t = { series1: "#826af9", series2: "#d2b0ff", bg: "#f8d3ff" },
        l = { series1: "#fee802", series2: "#F1F0F2", series3: "#826bf8", series4: "#3fd0bd", series5: "#33ff80", series6: "#ff5733" },
        i = { series1: "#29dac7", series2: "#60f2ca", series3: "#a5f8cd" },
        n = { bg: "#1D9FF2" };
    function c(e, o) {
        let r = 0;
        for (var s = []; r < e; ) {
            var a = "w" + (r + 1).toString(),
                t = Math.floor(Math.random() * (o.max - o.min + 1)) + o.min;
            s.push({ x: a, y: t }), r++;
        }
        return s;
    }


    // var d = document.querySelector("#lineAreaChart"),

    //     d = (null !== d && new ApexCharts(d, h).render(), document.querySelector("#donutChartTest")),
    //     h = {
    //         chart: { height: 390, type: "donut" },
    //         labels: ["In Progress", "Resolved", "Waiting for support", "Pending", "Cancel", "Escalate"],
    //         series: [21, 7, 25, 25, 12, 10],
    //         colors: [l.series1, l.series5, l.series3, l.series4 ,l.series6, l.series2],
    //         stroke: { show: !1, curve: "straight" },
    //         dataLabels: {
    //             enabled: !0,
    //             formatter: function (e, o) {
    //                 return parseInt(e, 10) + "%";
    //             },
    //         },
    //         legend: { show: !0, position: "bottom", markers: { offsetX: -3 }, itemMargin: { vertical: 3, horizontal: 10 }, labels: { colors: a, useSeriesColors: !1 } },
    //         plotOptions: {
    //             pie: {
    //                 donut: {
    //                     labels: {
    //                         show: !0,
    //                         name: { fontSize: "2rem", fontFamily: "Public Sans" },
    //                         value: {
    //                             fontSize: "1.2rem",
    //                             color: a,
    //                             fontFamily: "Public Sans",
    //                             formatter: function (e) {
    //                                 return parseInt(e, 10) + "%";
    //                             },
    //                         },
    //                         total: {
    //                             show: !0,
    //                             fontSize: "1.5rem",
    //                             color: o,
    //                             label: "Operational",
    //                             formatter: function (e) {
    //                                 return "42%";
    //                             },
    //                         },
    //                     },
    //                 },
    //             },
    //         },
    //         responsive: [
    //             { breakpoint: 992, options: { chart: { height: 380 }, legend: { position: "bottom", labels: { colors: a, useSeriesColors: !1 } } } },
    //             {
    //                 breakpoint: 576,
    //                 options: {
    //                     chart: { height: 320 },
    //                     plotOptions: { pie: { donut: { labels: { show: !0, name: { fontSize: "1.5rem" }, value: { fontSize: "1rem" }, total: { fontSize: "1.5rem" } } } } },
    //                     legend: { position: "bottom", labels: { colors: a, useSeriesColors: !1 } },
    //                 },
    //             },
    //             { breakpoint: 420, options: { chart: { height: 280 }, legend: { show: !1 } } },
    //             { breakpoint: 360, options: { chart: { height: 250 }, legend: { show: !1 } } },
    //         ],
    //     };
    null !== d && new ApexCharts(d, h).render();
})();
