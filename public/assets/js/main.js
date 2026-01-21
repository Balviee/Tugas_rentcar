(function ($) {
    "use strict";

    // Spinner
    setTimeout(function () {
        if ($("#spinner").length > 0) {
            $("#spinner").removeClass("show");
        }
    }, 1);

    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $(".back-to-top").fadeIn("slow");
        } else {
            $(".back-to-top").fadeOut("slow");
        }
    });

    $(".back-to-top").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 1500, "easeInOutExpo");
        return false;
    });

    // Sidebar Toggler
    $(".sidebar-toggler").click(function () {
        $(".sidebar, .content").toggleClass("open");
        return false;
    });

    // Progress Bar
    if ($(".pg-bar").length) {
        $(".pg-bar").waypoint(
            function () {
                $(".progress .progress-bar").each(function () {
                    $(this).css("width", $(this).attr("aria-valuenow") + "%");
                });
            },
            { offset: "80%" }
        );
    }

    // Calendar
    if ($("#calender").length) {
        $("#calender").datetimepicker({
            inline: true,
            format: "L",
        });
    }

    // Testimonials carousel
    if ($(".testimonial-carousel").length) {
        $(".testimonial-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1000,
            items: 1,
            dots: true,
            loop: true,
            nav: false,
        });
    }

    // === CHARTS (AMAN) ===

    function createChart(selector, config) {
        var el = $(selector);
        if (el.length) {
            new Chart(el.get(0).getContext("2d"), config);
        }
    }

    createChart("#worldwide-sales", {
        type: "bar",
        data: {
            labels: ["2016", "2017", "2018", "2019", "2020", "2021", "2022"],
            datasets: [
                {
                    label: "USA",
                    data: [15, 30, 55, 65, 60, 80, 95],
                    backgroundColor: "rgba(0,156,255,.7)",
                },
                {
                    label: "UK",
                    data: [8, 35, 40, 60, 70, 55, 75],
                    backgroundColor: "rgba(0,156,255,.5)",
                },
                {
                    label: "AU",
                    data: [12, 25, 45, 55, 65, 70, 60],
                    backgroundColor: "rgba(0,156,255,.3)",
                },
            ],
        },
        options: { responsive: true },
    });

    createChart("#salse-revenue", {
        type: "line",
        data: {
            labels: ["2016", "2017", "2018", "2019", "2020", "2021", "2022"],
            datasets: [
                {
                    label: "Sales",
                    data: [15, 30, 55, 45, 70, 65, 85],
                    fill: true,
                    backgroundColor: "rgba(0,156,255,.5)",
                },
                {
                    label: "Revenue",
                    data: [99, 135, 170, 130, 190, 180, 270],
                    fill: true,
                    backgroundColor: "rgba(0,156,255,.3)",
                },
            ],
        },
        options: { responsive: true },
    });

    createChart("#line-chart", {
        type: "line",
        data: {
            labels: [50, 60, 70, 80, 90, 100, 110, 120, 130, 140, 150],
            datasets: [
                {
                    label: "Sales",
                    data: [7, 8, 8, 9, 9, 9, 10, 11, 14, 14, 15],
                    fill: false,
                    backgroundColor: "rgba(0,156,255,.3)",
                },
            ],
        },
        options: { responsive: true },
    });

    createChart("#bar-chart", {
        type: "bar",
        data: {
            labels: ["Italy", "France", "Spain", "USA", "Argentina"],
            datasets: [
                {
                    data: [55, 49, 44, 24, 15],
                    backgroundColor: [
                        "rgba(0,156,255,.7)",
                        "rgba(0,156,255,.6)",
                        "rgba(0,156,255,.5)",
                        "rgba(0,156,255,.4)",
                        "rgba(0,156,255,.3)",
                    ],
                },
            ],
        },
        options: { responsive: true },
    });

    createChart("#pie-chart", {
        type: "pie",
        data: {
            labels: ["Italy", "France", "Spain", "USA", "Argentina"],
            datasets: [
                {
                    data: [55, 49, 44, 24, 15],
                    backgroundColor: [
                        "rgba(0,156,255,.7)",
                        "rgba(0,156,255,.6)",
                        "rgba(0,156,255,.5)",
                        "rgba(0,156,255,.4)",
                        "rgba(0,156,255,.3)",
                    ],
                },
            ],
        },
        options: { responsive: true },
    });

    createChart("#doughnut-chart", {
        type: "doughnut",
        data: {
            labels: ["Italy", "France", "Spain", "USA", "Argentina"],
            datasets: [
                {
                    data: [55, 49, 44, 24, 15],
                    backgroundColor: [
                        "rgba(0,156,255,.7)",
                        "rgba(0,156,255,.6)",
                        "rgba(0,156,255,.5)",
                        "rgba(0,156,255,.4)",
                        "rgba(0,156,255,.3)",
                    ],
                },
            ],
        },
        options: { responsive: true },
    });
})(jQuery);
