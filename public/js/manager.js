function switchManagerTab(tabName, element) {
    document.querySelectorAll('[id^="manager-tab-"]').forEach(function(el) {
        el.classList.add('d-none');
    });
    document.querySelectorAll('.nav-pills .nav-link').forEach(function(link) {
        link.style.backgroundColor = 'transparent';
        link.classList.remove('bg-accent', 'active-tab');
        var span = link.querySelector('span');
        span.classList.remove('text-white');
        span.classList.add('text-secondary');
    });

    document.getElementById('manager-tab-' + tabName).classList.remove('d-none');

    element.style.backgroundColor = '#FF3126';
    element.classList.add('bg-accent', 'active-tab');
    var span = element.querySelector('span');
    span.classList.remove('text-secondary');
    span.classList.add('text-white');
    return false;
}