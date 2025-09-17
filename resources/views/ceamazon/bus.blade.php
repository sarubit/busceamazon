@extends('layouts.app')

@section('content')
<style>
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
  }

  #map {
    width: 100vw;
    height: calc(100vh - 100px - 192px); /* altura total menos o cabeçalho e o rodapé*/
    position: relative;
  }

  #info {
    position: absolute;
    bottom: 0;
    left: 0;
    z-index: 999;
    background: rgba(255, 255, 255, 0.9);
    font-size: 16px;
    padding: 10px 20px;
    border-top-right-radius: 8px;
    box-shadow: 0 0 5px #aaa;
  }
</style>

<div id="map">
  <div id="info">
    <!-- Latitude: <span id="lat">-</span> |
    Longitude: <span id="lon">-</span> | -->
    Última Atualização: <span id="time">-</span>
  </div>
</div>
@endsection

@push('scripts')e
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
mapboxgl.accessToken = 'pk.eyJ1Ijoic2FydWJpIiwiYSI6ImNtOWh4ZGppNTA1bTMybHB0Nzg3YWt3NnMifQ.6bEb5KYPNYBH8wvXVtZDBA';

const map = new mapboxgl.Map({
  container: 'map',
  style: 'mapbox://styles/mapbox/streets-v11',
  center: [-48.45155, -1.47279],
  zoom: 14,
  interactive: true
});


const marker = new mapboxgl.Marker({ color: 'green' })
  .setLngLat([-48.457288, -1.475862])
  .addTo(map);


const stops = [
  { name: "Estacionamento", coordinates: [-48.45859, -1.47281] },
  { name: "Portão 3", coordinates: [-48.45155, -1.47279] },
  { name: "Ceamazon", coordinates: [-48.44697, -1.46733] }
];

const makeSmallBlueMarker = () => {
  const el = document.createElement('div');
  el.style.width = '16px';
  el.style.height = '16px';
  el.style.borderRadius = '50%';
  el.style.backgroundColor = 'blue';
  el.style.border = '2px solid white';
  el.style.boxShadow = '0 0 3px rgba(0,0,0,0.4)';
  return el;
};

stops.forEach(stop => {
  new mapboxgl.Marker(makeSmallBlueMarker())
    .setLngLat(stop.coordinates)
    .setPopup(new mapboxgl.Popup().setText(stop.name))
    .addTo(map);
});


function updateLocation() {
  $.get("/api/next-location", function(data) {
    if (!data || !data.lat || !data.lon) return;

    const lat = parseFloat(data.lat);
    const lon = parseFloat(data.lon);

    marker.setLngLat([lon, lat]);
    $("#lat").text(lat.toFixed(5));
    $("#lon").text(lon.toFixed(5));
    $("#time").text(data.time);
  }).fail((xhr, status, error) => {
    console.error("Erro na requisição AJAX:", status, error);
  });
}

document.addEventListener("DOMContentLoaded", function () {
  updateLocation();
  setInterval(updateLocation, 500);
});
</script>
@endpush
