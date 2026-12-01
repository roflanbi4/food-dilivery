function switchTab(tabName, element) {
    document.getElementById('tab-profile-content').classList.add('d-none');
    document.getElementById('tab-orders-content').classList.add('d-none');
    document.getElementById('tab-addresses-content').classList.add('d-none');
    document.querySelectorAll('.nav-pills .nav-link').forEach(function(link) {
        link.classList.remove('bg-accent', 'text-white', 'active-tab');
        link.classList.add('text-secondary');
        link.querySelector('span').classList.remove('text-white');
        link.querySelector('span').classList.add('text-secondary');
    });

    document.getElementById('tab-' + tabName + '-content').classList.remove('d-none');

    element.classList.remove('text-secondary');
    element.classList.add('bg-accent', 'text-white', 'active-tab');
    element.querySelector('span').classList.remove('text-secondary');
    element.querySelector('span').classList.add('text-white');
    return false;
}

window.addEventListener('DOMContentLoaded', function() {
    var ordersTab = document.querySelector('.nav-pills .nav-link:nth-child(2)');
    if (ordersTab) {
        ordersTab.classList.remove('text-secondary');
        ordersTab.classList.add('bg-accent', 'text-white', 'active-tab');
        ordersTab.querySelector('span').classList.remove('text-secondary');
        ordersTab.querySelector('span').classList.add('text-white');
    }
    document.getElementById('tab-orders-content')?.classList.remove('d-none');
});