<?php include '../partials/header.php'; ?>
<div class="container">
<div class="section-title"><h2>Peta Outlet Bandung</h2></div>
<div id="map"></div>
</div>
<script>
var map = L.map('map').setView([-6.9,107.6],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
var outlets=[["Laundry Wina",-6.86,107.63],["Laundry Quality",-6.85,107.64]];
outlets.forEach(o=>{L.marker([o[1],o[2]]).addTo(map).bindPopup(o[0]);});
</script>
<?php include '../partials/footer.php'; ?>
