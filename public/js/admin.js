function switchAdminTab(tabName, element) {
    document.querySelectorAll('[id^="admin-tab-"]').forEach(function(el) {
        el.classList.add('d-none');
    });
    document.querySelectorAll('.nav-pills .nav-link').forEach(function(link) {
        link.classList.remove('bg-accent', 'text-white', 'active-tab');
        link.classList.add('text-secondary');
        var span = link.querySelector('span');
        span.classList.remove('text-white');
        span.classList.add('text-secondary');
    });

    document.getElementById('admin-tab-' + tabName).classList.remove('d-none');

    element.classList.add('bg-accent', 'text-white', 'active-tab');
    element.classList.remove('text-secondary');
    var span = element.querySelector('span');
    span.classList.remove('text-secondary');
    span.classList.add('text-white');
    return false;
}