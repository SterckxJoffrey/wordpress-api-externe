console.log("SPA SCRIPT CHARGÉ");
(function () {
    var main = document.querySelector('main');

    function isSameOrigin(url) {
        try { return new URL(url).origin === location.origin; }
        catch (e) { return false; }
    }

    function isInternal(href) {
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return false;
        if (!isSameOrigin(href)) return false;
        if (/\/(wp-admin|wp-login|wp-cron)/.test(href)) return false;
        return true;
    }

    function parsePage(html) {
        var doc = (new DOMParser()).parseFromString(html, 'text/html');
        return {
            title: doc.title,
            main: doc.querySelector('main')
        };
    }

function navigate(url, push) {
    main.classList.add('spa-loading');

    fetch(url)
        .then(function (r) { return r.text(); })
        .then(function (html) {
            var page = parsePage(html);

            if (!page.main) { location.href = url; return; }

            main.innerHTML = page.main.innerHTML;
            document.title = page.title;

            if (push) history.pushState(null, '', url);

            window.scrollTo(0, 0);
            main.classList.remove('spa-loading');

            // 🔥 AJOUT IMPORTANT
            onPageChanged(url);
        })
        .catch(function () { location.href = url; });
}
function onPageChanged(url) {

    console.log("PAGE:", url);

    const container = document.getElementById("news-container");

    console.log("container check:", container);

    if (container) {
        console.log("📰 loadNews déclenché");
        loadNews();
    }
}

    document.addEventListener('click', function (e) {
        var link = e.target.closest('a');
        if (!link) return;
        var href = link.getAttribute('href');
        if (!isInternal(link.href)) return;
        e.preventDefault();
        if (link.href === location.href) return;
        navigate(link.href, true);
    });

    window.addEventListener('popstate', function () {
        navigate(location.href, false);
    });
})();

async function loadNews() {

    console.log("loadNews exécuté");

    const container = document.getElementById("news-container");

    if (!container) {
        console.log("❌ container NULL");
        return;
    }

    // 🔥 récupérer filtres
    const category = document.getElementById("categoryFilter")?.value;
    const search = document.getElementById("searchInput")?.value;

    // 🔥 construire URL API
    let url = "/wp-json/custom/v1/news";

    const params = [];

    if (category) params.push("category=" + category);
    if (search) params.push("q=" + encodeURIComponent(search));

    if (params.length > 0) {
        url += "?" + params.join("&");
    }

    console.log("API URL:", url);

    try {
        const res = await fetch(url);
        const data = await res.json();

        if (!data.articles || data.articles.length === 0) {
            container.innerHTML = "<p>Aucune actualité disponible.</p>";
            return;
        }

        container.innerHTML = data.articles.map(article => `
            <div class="card">
                <img src="${article.urlToImage || ''}" />
                <div class="card-content">
                    <h3>${article.title}</h3>
                    <p>${article.description || ''}</p>
                    <small>${article.source?.name || ''}</small><br>
                    <small>${new Date(article.publishedAt).toLocaleDateString()}</small><br>
                    <a href="${article.url}" target="_blank" class="btn">Lire l’article</a>
                </div>
            </div>
        `).join('');

    } catch (e) {
        console.error(e);
        container.innerHTML = "<p>Erreur de chargement des actualités.</p>";
    }
}