<footer class="app-footer">
    <div class="float-end d-none d-sm-inline">PayMax Gateway</div>
    <!--begin::Copyright--> <strong>

        Copyright &copy; 2014-2024&nbsp;
        <a href="#" class="text-decoration-none">PayMax Co, Ltd.</a>
    </strong>
    All rights reserved.
</footer>
</div>
<script>
$.fn.dataTable.ext.errMode = 'none';

$('#myTable').on('error.dt', function(e, settings, techNote, message) {
    console.log('DataTables error: ', message);
});

$(document).ready(function() {
    $('#myTable').DataTable({
        "lengthMenu": [20, 40, 60, 80, 100],
        searching: false
    });
});

$(document).ready(function() {
    $('#myTable').DataTable({
        "language": {
            "zeroRecords": "No records found.",
            "infoEmpty": "No records available",
            "emptyTable": "No data available in table",
            "error": ""
        },
        "initComplete": function(settings, json) {
            if (json.data.length === 0) {
                $('#myTable').append('<tr><td colspan="9">No records found.</td></tr>');
            }
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.3.0/browser/overlayscrollbars.browser.es6.min.js"
    integrity="sha256-H2VM7BKda+v2Z4+DRy69uknwxjyDRhszjXFhsL4gD3w=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha256-whL0tQWoY1Ku1iskqPFvmZ+CHsvmRWx/PIoEvIeWh4I=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha256-YMa+wAM6QkVyz999odX7lPRxkoYAan8suedu4k2Zur8=" crossorigin="anonymous"></script>
<script src="public/dist/js/adminlte.js"></script>
<script>
const SELECTOR_SIDEBAR_WRAPPER = ".sidebar-wrapper";
const Default = {
    scrollbarTheme: "os-theme-light",
    scrollbarAutoHide: "leave",
    scrollbarClickScroll: true,
};
document.addEventListener("DOMContentLoaded", function() {
    const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
    if (
        sidebarWrapper &&
        typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== "undefined"
    ) {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
                theme: Default.scrollbarTheme,
                autoHide: Default.scrollbarAutoHide,
                clickScroll: Default.scrollbarClickScroll,
            },
        });
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
    integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ=" crossorigin="anonymous"></script>
<script>
const connectedSortables =
    document.querySelectorAll(".connectedSortable");
connectedSortables.forEach((connectedSortable) => {
    let sortable = new Sortable(connectedSortable, {
        group: "shared",
        handle: ".card-header",
    });
});

const cardHeaders = document.querySelectorAll(
    ".connectedSortable .card-header",
);
cardHeaders.forEach((cardHeader) => {
    cardHeader.style.cursor = "move";
});
</script> <!-- apexcharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
    integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
<script>
const sales_chart = new ApexCharts(
    document.querySelector("#revenue-chart"),
    sales_chart_options,
);
sales_chart.render();
</script> <!-- jsvectormap -->
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
    integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
    integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
<script>
const map = new jsVectorMap({
    selector: "#world-map",
    map: "world",
});

const sparkline1 = new ApexCharts(
    document.querySelector("#sparkline-1"),
    option_sparkline1,
);
sparkline1.render();

const option_sparkline2 = {
    series: [{
        data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
    }, ],
    chart: {
        type: "area",
        height: 50,
        sparkline: {
            enabled: true,
        },
    },
    stroke: {
        curve: "straight",
    },
    fill: {
        opacity: 0.3,
    },
    yaxis: {
        min: 0,
    },
    colors: ["#DCE6EC"],
};

const sparkline2 = new ApexCharts(
    document.querySelector("#sparkline-2"),
    option_sparkline2,
);
sparkline2.render();

const option_sparkline3 = {
    series: [{
        data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
    }, ],
    chart: {
        type: "area",
        height: 50,
        sparkline: {
            enabled: true,
        },
    },
    stroke: {
        curve: "straight",
    },
    fill: {
        opacity: 0.3,
    },
    yaxis: {
        min: 0,
    },
    colors: ["#DCE6EC"],
};

const sparkline3 = new ApexCharts(
    document.querySelector("#sparkline-3"),
    option_sparkline3,
);
sparkline3.render();
</script>

</body>

</html>