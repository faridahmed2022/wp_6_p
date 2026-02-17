(function($){
    $(document).ready(function(){
        $('.orabooks-counter').each(function(){
            var $el = $(this);
            var val = parseFloat($el.data('value')) || 0;
            $({countNum: 0}).animate({countNum: val},{
                duration: 800,
                easing: 'swing',
                step: function(){
                    $el.text(this.countNum.toFixed(0));
                },
                complete: function(){
                    $el.text(val.toLocaleString());
                }
            });
        });
        
        //Accounting module dashboard left site collapsible menu
        $('#sidebarToggle').on('click', function() {
            $('#sidebar').toggleClass('w-64 w-16');
        });

        // Charts
        const ctxRevenue = document.getElementById('revenueChart');
        const ctxExpenses = document.getElementById('expensesChart');
        const ctxUsers = document.getElementById('usersChart');

        if (ctxRevenue) {
            new Chart(ctxRevenue, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Revenue ($)',
                        data: [12000, 19000, 15000, 22000, 27000, 32000],
                        borderColor: '#2563EB',
                        backgroundColor: 'rgba(37,99,235,0.2)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        if (ctxExpenses) {
            new Chart(ctxExpenses, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        label: 'Expenses ($)',
                        data: [5000, 7000, 6500, 8000, 7200, 9100],
                        backgroundColor: '#F59E0B'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        if (ctxUsers) {
            new Chart(ctxUsers, {
                type: 'line',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        label: 'New Users',
                        data: [10, 25, 40, 60],
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16,185,129,0.2)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }
        
    });
})(jQuery);

// jQuery(document).ready(function($){
    // $('#sidebarToggle').on('click', function() {
        // $('#sidebar').toggleClass('w-64 w-16');
        // $('#sidebar nav a span').toggleClass('hidden');
    // });
// });
