<?php
/*
Template Name: Actualité Page
*/
get_header();
?>

<main>
  <section class="news-section">

    <h1>Actualité</h1>

    <!-- 🔥 FILTRES -->
    <div class="filters">

      <select id="categoryFilter">
        <option value="">Toutes les catégories</option>
        <option value="business">Business</option>
        <option value="technology">Technology</option>
        <option value="sports">Sports</option>
        <option value="health">Health</option>
        <option value="entertainment">Entertainment</option>
      </select>

      <input
        type="text"
        id="searchInput"
        placeholder="Rechercher une actualité..."
      />

      <button onclick="loadNews()">Rechercher</button>

    </div>

    <!-- 🔥 NEWS -->
    <div id="news-container">Chargement...</div>

  </section>
</main>

<?php get_footer(); ?>