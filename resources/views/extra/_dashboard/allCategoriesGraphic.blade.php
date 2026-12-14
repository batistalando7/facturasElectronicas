@push('scripts')
    @if (Auth::user()->role === 'admin' || Auth::user()->role === 'departmentHead')
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                // Blade → JS
                var categoryData = {!! $categoryDataJson ?? 0 !!} || [];

                // ---------- APEXCHARTS: UNICO GRÁFICO PARA TODAS AS CATEGORIAS ----------
                try {
                    if (typeof ApexCharts === 'undefined') {
                        console.warn('ApexCharts não encontrado');
                        return;
                    }

                    if (!Array.isArray(categoryData) || categoryData.length === 0) {
                        console.info('Sem categorias para mostrar');
                        return;
                    }

                    // ---------- Ajustes ----------
                    // 1) columnWidth: controla a finura das barras.
                    //    Ex.: '8%' = muito fino, '20%' = mais grosso.
                    //    Recomendo começar em 12% e ajustar conforme necessario.
                    var columnWidth = (categoryData.length > 18) ? '5%' : (categoryData.length > 10) ? '6%' : '8%';

                    // 2) chartHeight: aumenta com o número de categorias para manter espaçamento.
                    //    Cada categoria ocupa ~ (rowHeight) px; ajusta rowHeight se quiseres mais/menos espaço.
                    var rowHeight = 28; // px por categoria (aumenta se quiseres mais espaço vertical)
                    var baseHeight = 360; // minimo
                    var calculated = Math.max(baseHeight, Math.min(1200, categoryData.length * rowHeight +
                        120)); // limitado entre base e 1200
                    var chartHeight = calculated;

                    // ---------- preparar arrays ----------
                    var categories = categoryData.map(function(c) {
                        return c.name;
                    });
                    var values = categoryData.map(function(c) {
                        return c.count;
                    });

                    // Gera paleta repetida
                    var palette = ["#DC3545", "#FF9F43", "#25b865", "#3454d1"];
                    var colors = categories.map(function(_, i) {
                        return palette[i % palette.length];
                    });

                    var options = {
                        series: [{
                            name: 'Funcionários',
                            data: values
                        }],
                        chart: {
                            type: 'bar',
                            height: chartHeight,
                            toolbar: {
                                show: false
                            }
                        },
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: columnWidth,
                                borderRadius: 8,
                                endingShape: 'rounded',
                                distributed: true
                            }
                        },
                        dataLabels: {
                            enabled: false
                        },
                        xaxis: {
                            categories: categories,
                            labels: {
                                rotate: -12,
                                style: {
                                    colors: '#6B7280',
                                    fontSize: '12px'
                                }
                            },
                            axisTicks: {
                                show: false
                            },
                            axisBorder: {
                                show: false
                            }
                        },
                        yaxis: {
                            min: 0,
                            labels: {
                                style: {
                                    colors: '#6B7280'
                                }
                            },
                            title: {
                                text: 'Nº de Funcionários',
                                style: {
                                    color: '#6B7280'
                                }
                            }
                        },
                        grid: {
                            borderColor: '#E5E7EB',
                            strokeDashArray: 4,
                            padding: {
                                left: 10,
                                right: 10,
                                top: 10,
                                bottom: 10
                            }
                        },
                        tooltip: {
                            theme: 'light',
                            y: {
                                formatter: function(val) {
                                    return val ;
                                }
                            }
                        },
                        colors: colors,
                        fill: {
                            opacity: 0.95,
                            color: colors
                        },
                        legend: {
                            show: false
                        },
                        responsive: [{
                            breakpoint: 768,
                            options: {
                                plotOptions: {
                                    bar: {
                                        columnWidth: '35%'
                                    }
                                },
                                chart: {
                                    height: Math.max(280, Math.min(800, categoryData.length * 22 + 80))
                                },
                                xaxis: {
                                    labels: {
                                        rotate: -30
                                    }
                                }
                            }
                        }]
                    };

                    var el = document.querySelector('#allCategoriesChart');
                    if (!el) {
                        console.warn('#allCategoriesChart não encontrado');
                        return;
                    }
                    var chart = new ApexCharts(el, options);
                    chart.render().catch(function(err) {
                        console.error('Erro ao renderizar gráfico:', err);
                    });

                    // ------------------------------------------------------------
                    // Dicas de ajuste:
                    // - Para deixar as barras ainda mais finas: alterar `columnWidth` para '6%' ou '8%'.
                    // - Para aumentar espaço vertical entre barras quando houver muitas categorias:
                    //      aumentar var rowHeight acima (ex.: 36).
                    // - As barras para estarem na mesma base usei:  yaxis.min = 0.
                    // - O gráfico auto-ajusta o height com base no nº de categorias.
                    // ------------------------------------------------------------
                } catch (err) {
                    console.error('Erro ao inicializar categorias chart:', err);
                }
            });
        </script>
    @endif
@endpush
