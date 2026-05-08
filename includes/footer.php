  <section id="get-started">
    <h2>Ready to discover your next favorite dish?</h2>
    <a href="recommendations.php"><button>Get Recommendations</button></a>
  </section>  
  <footer>
    <p>&copy; 2025 Tasty Reps. All rights reserved.</p>
  </footer>  

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const mobileNav = document.getElementById('mobileNav');

    menuToggle.addEventListener('click', () => {
      mobileNav.classList.toggle('active');
    });
    
    function toggleDropdown(toggleElement) {
  const parent = toggleElement.closest(".dropdown");
  parent.classList.toggle("open");
}

let searchForm = document.querySelector(".search-form");
let searchBtn = document.querySelector("#search-btn");

searchBtn.onclick = () => {
  searchForm.classList.toggle("active");
};
  
  
  const themeSwitch = document.getElementById('themeSwitch');
  const body = document.body;

  // Check local storage
  if (localStorage.getItem('theme') === 'dark') {
    themeSwitch.checked = true;
    body.classList.add('dark-mode');
  } else {
    body.classList.add('light-mode');
  }

  themeSwitch.addEventListener('change', () => {
    if (themeSwitch.checked) {
      body.classList.replace('light-mode', 'dark-mode');
      localStorage.setItem('theme', 'dark');
    } else {
      body.classList.replace('dark-mode', 'light-mode');
      localStorage.setItem('theme', 'light');
    }
  });
  
  document.querySelectorAll('.fa-heart').forEach(icon => {
  icon.addEventListener('click', function () {
    const recipeId = this.getAttribute('data-recipe-id');
    fetch('./ajax/toggle_favorite.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'recipe_id=' + encodeURIComponent(recipeId)
    })
    .then(response => response.json())
    .then(data => {
      if (data.status === 'success') {
        if (data.favorited) {
          icon.classList.add('favorited');
          icon.classList.remove('not-favorited');
          icon.style.color = 'red';
          icon.title = 'Unfavorite';
          Swal.fire({
            icon: 'success',
            title: 'Added to favorites!',
            toast: true,
            position: 'top-end',
            timer: 1500,
            showConfirmButton: false
          });
        } else {
          icon.classList.remove('favorited');
          icon.classList.add('not-favorited');
          icon.style.color = 'gray';
          icon.title = 'Save as favorite';
          Swal.fire({
            icon: 'info',
            title: 'Removed from favorites!',
            toast: true,
            position: 'top-end',
            timer: 1500,
            showConfirmButton: false
          });
        }
      } else if (data.status === 'not_logged_in') {
        Swal.fire({
          icon: 'warning',
          title: 'Please log in to save favorites',
          confirmButtonText: 'OK'
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: data.message || 'Something went wrong',
        });
      }
    })
    .catch(err => {
      Swal.fire({
        icon: 'error',
        title: 'Request failed',
        text: err.toString(),
      });
    });
  });
});

function aosInit() {
  AOS.init({
    duration: 600,
    easing: "ease-in-out",
    once: false,
    mirror: false,
  });
}

window.addEventListener("load", aosInit);


new TomSelect("#search-input", {
  create: false,
  persist: false,
  maxItems: null,
  plugins: ['remove_button'],
  valueField: 'value',
  labelField: 'text',
  searchField: 'text',
  load: function(query, callback) {
    if (!query.length) return callback();
    fetch('search-ingredients.php?q=' + encodeURIComponent(query))
      .then(res => res.json())
      .then(json => callback(json.map(i => ({ value: i, text: i }))))
      .catch(() => callback());
  }
});
</script>
  
  </body></html>