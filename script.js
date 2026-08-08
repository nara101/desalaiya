// Navbar scroll effect
window.addEventListener("scroll", function() {
  var navbar = document.querySelector(".navbar-custom");
  if (navbar) {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  }
});

// Visitor widget toggle
function toggleVisitor() {
  var widget = document.querySelector(".visitor-widget");
  if (widget) widget.classList.toggle("active");
}

// Load visitor data from PHP
function loadVisitorData() {
  fetch("track_visitor.php")
    .then(function(res) { return res.json(); })
    .then(function(data) {
      var fmt = function(n) { return n.toLocaleString('id-ID'); };
      var el = function(id) { return document.getElementById(id); };
      if (el('vHariIni')) el('vHariIni').textContent = fmt(data.hari_ini);
      if (el('vKemarin')) el('vKemarin').textContent = fmt(data.kemarin);
      if (el('vMingguIni')) el('vMingguIni').textContent = fmt(data.minggu_ini);
      if (el('vMingguLalu')) el('vMingguLalu').textContent = fmt(data.minggu_lalu);
      if (el('vBulanIni')) el('vBulanIni').textContent = fmt(data.bulan_ini);
      if (el('vBulanLalu')) el('vBulanLalu').textContent = fmt(data.bulan_lalu);
      if (el('vTotal')) el('vTotal').textContent = fmt(data.total);
      if (el('vToggleCount')) el('vToggleCount').textContent = fmt(data.hari_ini) + ' Hari Ini';
    })
    .catch(function() {});
}

if (document.getElementById('visitorWidget')) {
  loadVisitorData();
}

// Stat counter animation (profil page)
var statBoxes = document.querySelectorAll('.stat-box');

function animateStats() {
  statBoxes.forEach(function(box) {
    var boxTop = box.getBoundingClientRect().top;
    var windowHeight = window.innerHeight;

    if (boxTop < windowHeight - 100) {
      box.classList.add('show');

      var counter = box.querySelector('.counter');
      if (counter && !counter.classList.contains('done')) {
        var target = parseInt(box.dataset.number) || 0;
        var count = 0;
        var speed = target / 60;

        var update = function() {
          count += speed;
          if (count < target) {
            counter.innerText = Math.floor(count).toLocaleString('id-ID');
            requestAnimationFrame(update);
          } else {
            counter.innerText = target.toLocaleString('id-ID');
            counter.classList.add('done');
          }
        };
        update();
      }
    }
  });
}

if (statBoxes.length > 0) {
  window.addEventListener('scroll', animateStats);
  window.addEventListener('load', animateStats);
}

// Complaint widget toggle
function toggleComplaint() {
  var widget = document.getElementById("complaintWidget");
  if (widget) widget.classList.toggle("active");
}
