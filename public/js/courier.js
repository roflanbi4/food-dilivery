let mapScale = 1;
const mapViewport = document.getElementById('map-viewport');

function updateMapTransform() {
    if (mapViewport) {
        mapViewport.style.transform = `scale(${mapScale})`;
        mapViewport.style.transformOrigin = 'center center';
    }
}

document.getElementById('map-zoom-in')?.addEventListener('click', () => {
    mapScale = Math.min(mapScale + 0.2, 2.0);
    updateMapTransform();
});

document.getElementById('map-zoom-out')?.addEventListener('click', () => {
    mapScale = Math.max(mapScale - 0.2, 0.6);
    updateMapTransform();
});