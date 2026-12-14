/*
Template Name: StarCode & Dashboard Template
Author: StarCode Kh
Version: 1.1.0
Website: https://StarCode Kh.in/
Contact: StarCode Kh@gmail.com
File: dashboard hr init Js File
*/

// rgb to hex convert
function rgbToHex(rgb) {
    // Extract RGB values using regular expressions
    const rgbValues = rgb.match(/\d+/g);

    if (rgbValues.length === 3) {
        var [r, g, b] = rgbValues.map(Number);
    }
    // Ensure the values are within the valid range (0-255)
    r = Math.max(0, Math.min(255, r));
    g = Math.max(0, Math.min(255, g));
    b = Math.max(0, Math.min(255, b));

    // Convert each component to its hexadecimal representation
    const rHex = r.toString(16).padStart(2, '0');
    const gHex = g.toString(16).padStart(2, '0');
    const bHex = b.toString(16).padStart(2, '0');

    // Combine the hexadecimal values with the "#" prefix
    const hexColor = `#${rHex}${gHex}${bHex}`;

    return hexColor.toUpperCase(); // Convert to uppercase for consistency
}

// common function to get charts colors from class
function getChartColorsArray(chartId) {
    const chartElement = document.getElementById(chartId);
    if (chartElement) {
        const colors = chartElement.dataset.chartColors;
        if (colors) {
            const parsedColors = JSON.parse(colors);
            const mappedColors = parsedColors.map((value) => {
                const newValue = value.replace(/\s/g, "");
                if (!newValue.includes("#")) {
                    const element = document.querySelector(newValue);
                    if (element) {
                        const styles = window.getComputedStyle(element);
                        const backgroundColor = styles.backgroundColor;
                        return backgroundColor || newValue;
                    } else {
                        const divElement = document.createElement('div');
                        divElement.className = newValue;
                        document.body.appendChild(divElement);

                        const styles = window.getComputedStyle(divElement);
                        const backgroundColor = styles.backgroundColor.includes("#") ? styles.backgroundColor : rgbToHex(styles.backgroundColor);
                        return backgroundColor || newValue;
                    }
                } else {
                    return newValue;
                }
            });
            return mappedColors;
        } else {
            console.warn(`chart-colors attribute not found on: ${chartId}`);
        }
    }
}

var totalEmployeeChart = "";
var totalApplicationChart = "";
var hiredCandidatesChart = "";
var rejectedCandidatesChart = "";
var applicationReceivedChart = "";
var applicationReceivedChartRetail= "";
var applicationReceivedChartRetail1= "";
var applicationSoOrderChart = "";

function loadCharts() {
    //  Total Employee
    var totalEmployeeColors = "";
    totalEmployeeColors = getChartColorsArray("totalEmployee");
    if (totalEmployeeColors) {
        var options = {
            series: [10],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: totalEmployeeColors
        };

        if (totalEmployeeChart != "")
            totalEmployeeChart.destroy();
        totalEmployeeChart = new ApexCharts(document.querySelector("#totalEmployee"), options);
        totalEmployeeChart.render();
    }

    //  Total Application
    var totalApplicationColors = "";
    totalApplicationColors = getChartColorsArray("totalApplication");
    if (totalApplicationColors) {
        var options = {
            series: [60],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: totalApplicationColors
        };

        if (totalApplicationChart != "")
            totalApplicationChart.destroy();
        totalApplicationChart = new ApexCharts(document.querySelector("#totalApplication"), options);
        totalApplicationChart.render();
    }

    //  Hired Candidates
    var hiredCandidatesColors = "";
    hiredCandidatesColors = getChartColorsArray("hiredCandidates");
    if (hiredCandidatesColors) {
        var options = {
            series: [25],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: hiredCandidatesColors
        };

        if (hiredCandidatesChart != "")
            hiredCandidatesChart.destroy();
        hiredCandidatesChart = new ApexCharts(document.querySelector("#hiredCandidates"), options);
        hiredCandidatesChart.render();
    }

    //  Rejected Candidates
    var rejectedCandidatesColors = "";
    rejectedCandidatesColors = getChartColorsArray("rejectedCandidates");
    if (rejectedCandidatesColors) {
        var options = {
            series: [75],
            chart: {
                height: 110,
                type: 'radialBar',
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        margin: 0,
                        size: '50%',
                    },
                    track: {
                        margin: 2,
                    },
                    dataLabels: {
                        show: false
                    }
                }
            },
            grid: {
                padding: {
                    top: -15,
                    bottom: -15
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Total Employee'],
            colors: rejectedCandidatesColors
        };

        if (rejectedCandidatesChart != "")
            rejectedCandidatesChart.destroy();
        rejectedCandidatesChart = new ApexCharts(document.querySelector("#rejectedCandidates"), options);
        rejectedCandidatesChart.render();
    }

    //Application Received
    var applicationReceivedColors = "";
    applicationReceivedColors = getChartColorsArray("applicationReceivedChart");
    if (applicationReceivedColors && window.chartData) {
        
        var options = {
            series: [{
                name: 'Total WO Tahun ini',
                type: 'area',
                data: window.chartData.thisYear
            }, {
                name: 'Total WO Tahun Lalu',
                type: 'line',
                data: window.chartData.lastYear
            }],
            chart: {
                height: 315,
                type: 'line',
                stacked: false,
                margin: {
                    left: 0,
                    right: 0,
                    top: 0,
                    bottom: 0
                },
                toolbar: {
                    show: false,
                },
            },
            stroke: {
                width: [2, 2],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%'
                }
            },

            fill: {
                opacity: [0.03, 1],
                gradient: {
                    inverseColors: false,
                    shade: 'light',
                    type: "vertical",
                    opacityFrom: 0.85,
                    opacityTo: 0.55,
                    stops: [0, 100, 100, 100]
                }
            },
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            colors: getChartColorsArray("applicationReceivedChart"),
            markers: {
                size: 0
            },
            grid: {
                padding: {
                    top: -15,
                    right: 0,
                }
            },
            tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({ series, seriesIndex, dataPointIndex, w }) {
                        let month = w.globals.labels[dataPointIndex];

                        // Ambil data dari variabel global
                        let woThis = window.chartData.thisYear[dataPointIndex] || 0;
                        let qtyThis = window.chartData.qtyThisYear[dataPointIndex] || 0;
                        let woLast = window.chartData.lastYear[dataPointIndex] || 0;
                        let qtyLast = window.chartData.qtyLastYear[dataPointIndex] || 0;

                        return `
                            <div class="apex-tooltip">
                                <strong>${month}</strong><br>
                                <span style="color:#1e90ff;">●</span> Total WO Tahun Ini: <b>${woThis}</b> WO | Qty: <b>${qtyThis}</b> PCS<br>
                                <span style="color:#00b894;">●</span> Total WO Tahun Lalu: <b>${woLast}</b> WO | Qty: <b>${qtyLast}</b> PCS
                            </div>
                        `;
                    }
            }
            
        };

        if (applicationReceivedChart != "")
            applicationReceivedChart.destroy();
        applicationReceivedChart = new ApexCharts(document.querySelector("#applicationReceivedChart"), options);
        applicationReceivedChart.render();
    }

    //retail masuk
    var applicationReceivedColorsRetail = "";
    applicationReceivedColorsRetail = getChartColorsArray("applicationReceivedChartRetail");
    if (applicationReceivedColorsRetail && window.chartData) {
        
        var options = {
            series: [{
                name: 'Mutasi Masuk Tahun ini',
                type: 'area',
                data: window.chartData.thisYear
            }, {
                name: 'Mutasi Masuk Tahun Lalu',
                type: 'line',
                data: window.chartData.lastYear
            }],
            chart: {
                height: 315,
                type: 'line',
                stacked: false,
                margin: {
                    left: 0,
                    right: 0,
                    top: 0,
                    bottom: 0
                },
                toolbar: {
                    show: false,
                },
            },
            stroke: {
                width: [2, 2],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%'
                }
            },

            fill: {
                opacity: [0.03, 1],
                gradient: {
                    inverseColors: false,
                    shade: 'light',
                    type: "vertical",
                    opacityFrom: 0.85,
                    opacityTo: 0.55,
                    stops: [0, 100, 100, 100]
                }
            },
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            colors: getChartColorsArray("applicationReceivedChartRetail"),
            markers: {
                size: 0
            },
            grid: {
                padding: {
                    top: -15,
                    right: 0,
                }
            },
            tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({ series, seriesIndex, dataPointIndex, w }) {
                        let month = w.globals.labels[dataPointIndex];

                        // Ambil data dari variabel global
                        let woThis = window.chartData.thisYear[dataPointIndex] || 0;
                        let qtyThis = window.chartData.qtyThisYear[dataPointIndex] || 0;
                        let woLast = window.chartData.lastYear[dataPointIndex] || 0;
                        let qtyLast = window.chartData.qtyLastYear[dataPointIndex] || 0;

                        return `
                            <div class="apex-tooltip">
                                <strong>${month}</strong><br>
                                <span style="color:#1e90ff;">●</span> Total Mutasi Masuk Tahun Ini: <b>${woThis}</b> WO | Qty: <b>${qtyThis}</b> PCS<br>
                                <span style="color:#00b894;">●</span> Total Mutasi Masuk Lalu: <b>${woLast}</b> WO | Qty: <b>${qtyLast}</b> PCS
                            </div>
                        `;
                    }
            }
            
        };

        if (applicationReceivedChartRetail != "")
            applicationReceivedChartRetail.destroy();
        applicationReceivedChartRetail = new ApexCharts(document.querySelector("#applicationReceivedChartRetail"), options);
        applicationReceivedChartRetail.render();
    }

    //retail keluar
    var applicationReceivedColorsRetail1 = "";
    applicationReceivedColorsRetail1 = getChartColorsArray("applicationReceivedChartRetail1");
    if (applicationReceivedColorsRetail1 && window.chartData1) {
        
        var options = {
            series: [{
                name: 'Mutasi Keluar Tahun ini',
                type: 'area',
                data: window.chartData1.thisYear1
            }, {
                name: 'Mutasi Keluar Tahun Lalu',
                type: 'line',
                data: window.chartData1.lastYear1
            }],
            chart: {
                height: 315,
                type: 'line',
                stacked: false,
                margin: {
                    left: 0,
                    right: 0,
                    top: 0,
                    bottom: 0
                },
                toolbar: {
                    show: false,
                },
            },
            stroke: {
                width: [2, 2],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%'
                }
            },

            fill: {
                opacity: [0.03, 1],
                gradient: {
                    inverseColors: false,
                    shade: 'light',
                    type: "vertical",
                    opacityFrom: 0.85,
                    opacityTo: 0.55,
                    stops: [0, 100, 100, 100]
                }
            },
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            colors: getChartColorsArray("applicationReceivedChartRetail1"),
            markers: {
                size: 0
            },
            grid: {
                padding: {
                    top: -15,
                    right: 0,
                }
            },
            tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({ series, seriesIndex, dataPointIndex, w }) {
                        let month = w.globals.labels[dataPointIndex];

                        // Ambil data dari variabel global
                        let woThis = window.chartData1.thisYear1[dataPointIndex] || 0;
                        let qtyThis = window.chartData1.qtyThisYear1[dataPointIndex] || 0;
                        let woLast = window.chartData1.lastYear1[dataPointIndex] || 0;
                        let qtyLast = window.chartData1.qtyLastYear1[dataPointIndex] || 0;

                        return `
                            <div class="apex-tooltip">
                                <strong>${month}</strong><br>
                                <span style="color:#1e90ff;">●</span> Total Mutasi keluar Tahun Ini: <b>${woThis}</b> WO | Qty: <b>${qtyThis}</b> PCS<br>
                                <span style="color:#00b894;">●</span> Total Mutasi keluar Lalu: <b>${woLast}</b> WO | Qty: <b>${qtyLast}</b> PCS
                            </div>
                        `;
                    }
            }
            
        };

        if (applicationReceivedChartRetail1 != "")
            applicationReceivedChartRetail1.destroy();
        applicationReceivedChartRetail1 = new ApexCharts(document.querySelector("#applicationReceivedChartRetail1"), options);
        applicationReceivedChartRetail1.render();
    }


    //Application So Order
    var applicationReceivedSoOrder = "";
    applicationReceivedSoOrder = getChartColorsArray("applicationSoOrderChart");
    if (applicationReceivedSoOrder && window.chartData) {
        
        var options = {
            series: [{
                name: 'Omset Tahun Ini',
                type: 'area',
                data: window.chartData.hargaThisYear
            }, {
                name: 'Omset Tahun Lalu',
                type: 'line',
                data: window.chartData.hargaLastYear
            }],
            chart: {
                height: 315,
                type: 'line',
                stacked: false,
                margin: {
                    left: 0,
                    right: 0,
                    top: 0,
                    bottom: 0
                },
                toolbar: {
                    show: false,
                },
            },
            stroke: {
                width: [2, 2],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%'
                }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return new Intl.NumberFormat('id-ID').format(value);
                    }
                },
                title: {
                    text: 'Omset (Rp)'
                }
            },

            fill: {
                opacity: [0.03, 1],
                gradient: {
                    inverseColors: false,
                    shade: 'light',
                    type: "vertical",
                    opacityFrom: 0.85,
                    opacityTo: 0.55,
                    stops: [0, 100, 100, 100]
                }
            },
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            colors: getChartColorsArray("applicationSoOrderChart"),
            markers: {
                size: 0
            },
            grid: {
                padding: {
                    top: -15,
                    right: 0,
                }
            },
            tooltip: {
                    shared: true,
                    intersect: false,
                    custom: function({ series, seriesIndex, dataPointIndex, w }) {
                        let month = w.globals.labels[dataPointIndex];

                        // Ambil data dari variabel global
                        let hargaThis = window.chartData.hargaThisYear[dataPointIndex] || 0;
                        let woThis = window.chartData.thisYear[dataPointIndex] || 0;
                        let qtyThis = window.chartData.qtyThisYear[dataPointIndex] || 0;
                        
                        let hargaLast = window.chartData.hargaLastYear[dataPointIndex] || 0;
                        let woLast = window.chartData.lastYear[dataPointIndex] || 0;
                        let qtyLast = window.chartData.qtyLastYear[dataPointIndex] || 0;
                        
                          // Format harga
                        function rupiah(n) {
                            return new Intl.NumberFormat('id-ID').format(n);
                        }

                        return `
                            <div class="apex-tooltip">
                                <strong>${month}</strong><br>
                                <span style="color:#1e90ff;">●</span> Omset Tahun Ini: <b>${woThis}</b> WO | Qty: <b>${qtyThis}</b> PCS | Omset : <b>Rp ${rupiah(hargaThis)}</b> <br>
                                <span style="color:#00b894;">●</span> Omset Tahun Lalu: <b>${woLast}</b> WO | Qty: <b>${qtyLast}</b> PCS | Omset : <b>Rp ${rupiah(hargaLast)}</b>
                            </div>
                        `;
                    }
            }
            
        };

        if (applicationSoOrderChart != "")
            applicationSoOrderChart.destroy();
        applicationSoOrderChart = new ApexCharts(document.querySelector("#applicationSoOrderChart"), options);
        applicationSoOrderChart.render();
    }
}

window.addEventListener("resize", function () {
    setTimeout(() => {
        loadCharts();
    }, 0);
});
loadCharts();

//Stacked Columns
var options = {
    series: [{
        name: 'New',
        data: [44, 55, 41, 67, 22, 43, 14, 55, 41,]
    }, {
        name: 'Pending',
        data: [13, 23, 20, 8, 13, 27, 8, 20, 8,]
    }, {
        name: 'Completed',
        data: [11, 17, 15, 15, 21, 14, 24, 11, 17,]
    }, {
        name: 'Rejected',
        data: [21, 7, 25, 13, 22, 8, 13, 7, 25,]
    }],
    chart: {
        type: 'bar',
        height: 350,
        stacked: true,
        zoom: {
            enabled: true
        },
        toolbar: {
            show: false,
        },
    },
    plotOptions: {
        bar: {
            horizontal: false,
            borderRadius: 2,
            columnWidth: '25%',
        },
    },
    grid: {
        padding: {
            top: -15,
            bottom: 5,
            right: 0,
        }
    },
    xaxis: {
        categories: ['01', '02', '03', '04',
            '05', '06', '07', '08', '09'
        ],
    },
    dataLabels: {
        enabled: false
    },
    colors: getChartColorsArray("totalProjectChart"),
    legend: {
        position: 'bottom',
    },
    fill: {
        opacity: 1
    }
};

var chart = new ApexCharts(document.querySelector("#totalProjectChart"), options);
chart.render();

const options44 = {
    settings: {
        visibility: {
            theme: 'light',
        },
        selected: {
            month: 10,
            year: 2023,
        },
    },
    popups: {
        '2023-06-28': {
            modifier: '!bg-red-500 !text-white',
            html: 'Meeting with Designer',
        },
        '2023-07-13': {
            modifier: '!bg-red-500 !text-white text-bold',
            html: 'Meeting at 6:00 PM',
        },
        '2023-07-08': {
            modifier: '!bg-purple-500 !text-white text-bold',
            html: `<div>
        <div class="font-semibold underline mb-1">09:57 AM</div>
        <p class="text-slate-500 dark:text-zink-200">Developing Line Managers Conference</p>
      </div>`,
        },
        '2023-07-17': {
            modifier: '!bg-green-500 !text-white',
            html: `<div>
        <div class="font-semibold underline mb-1">12:00 PM</div>
        <p class="text-slate-500 dark:text-zink-200">Airplane in Las Vegas</p>
      </div>`,
        },
        '2023-11-11': {
            modifier: '!bg-purple-500 !text-white text-bold',
            html: `<div>
        <div class="font-semibold underline mb-1">09:57 AM</div>
        <p class="text-slate-500 dark:text-zink-200">Leadership Executive Summit</p>
      </div>`,
        },
        '2023-11-11': {
            modifier: '!bg-orange-500 !text-white text-bold',
            html: `<div>
        <p class="text-slate-500 dark:text-zink-200">Hospitality Project Discuses</p>
      </div>`,
        },
    },
};

const calendar = new VanillaCalendar('#calendar', options44);
calendar.init();
