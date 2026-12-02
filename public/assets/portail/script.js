document.documentElement.classList.add("js");

function normalize(text) {
  return text.toLowerCase().normalize("NFD").replace(/\p{M}/gu, "")
    .replace(/[^\p{L}\p{N}]+/gu, " ").trim();
}

function matchesQuery(text, query) {
  const normalizedText = normalize(text);
  return normalize(query).split(" ").every(word => normalizedText.includes(word));
}

function setCount(element, count, singular, plural) {
  element.textContent = count ? `${count} ${count === 1 ? singular : plural}` : "Aucun résultat.";
}

const nav = document.querySelector("#mainNav");
const menu = document.querySelector("#menuToggle");
menu.addEventListener("click", () => {
  menu.setAttribute("aria-expanded", String(nav.classList.toggle("open")));
});
document.addEventListener("keydown", event => {
  if (event.key === "Escape" && nav.classList.contains("open")) {
    nav.classList.remove("open");
    menu.setAttribute("aria-expanded", "false");
    menu.focus();
  }
});

const contrast = document.querySelector("#contrastBtn");
function applyContrast(enabled) {
  document.body.classList.toggle("high-contrast", enabled);
  contrast.setAttribute("aria-pressed", String(enabled));
}
try {
  applyContrast(localStorage.getItem("finances-contrast") === "true");
} catch {
  applyContrast(false);
}
contrast.addEventListener("click", () => {
  const enabled = contrast.getAttribute("aria-pressed") !== "true";
  applyContrast(enabled);
  try {
    localStorage.setItem("finances-contrast", String(enabled));
  } catch {
    // Keep the current page usable if browser storage is disabled.
  }
});

for (const area of document.querySelectorAll("[data-filter-area]")) {
  const controls = area.querySelector("[data-controls]");
  const query = controls.querySelector("[data-query]");
  const kind = controls.querySelector("[data-kind-filter]");
  const year = controls.querySelector("[data-year-filter]");
  const records = [...area.querySelectorAll("[data-record]")];

  function updateList() {
    let count = 0;
    for (const record of records) {
      const visible = matchesQuery(record.textContent, query.value)
        && (!kind?.value || kind.value === record.dataset.kind)
        && (!year?.value || year.value === record.dataset.year);
      record.hidden = !visible;
      count += Number(visible);
    }
    setCount(area.querySelector("[data-count]"), count, "élément", "éléments");
  }

  controls.hidden = false;
  query.addEventListener("input", updateList);
  kind?.addEventListener("change", updateList);
  year?.addEventListener("change", updateList);
  updateList();
}

const search = document.querySelector("#siteSearchForm");
if (search) {
  const query = new URLSearchParams(location.search).get("q")?.trim() || "";
  search.elements.q.value = query;
  if (normalize(query)) {
    const script = document.querySelector("#portal-script");
    const local = window.portalSearchIndex.filter(record =>
      matchesQuery(`${record.title} ${record.text} ${record.kind}`, query)
    );
    const renderResults = results => {
      setCount(document.querySelector("#searchStatus"), results.length, "résultat", "résultats");
      document.querySelector("#searchResults").replaceChildren(...results.map(record => {
        const item = document.createElement("li");
        item.className = "document-item";
        const details = document.createElement("div");
        const kind = document.createElement("span");
        kind.className = "doc-kind";
        kind.textContent = record.kind;
        const heading = document.createElement("h3");
        const link = document.createElement("a");
        link.href = new URL(record.url, script.dataset.siteRoot).href;
        link.textContent = record.title;
        heading.append(link);
        const summary = document.createElement("p");
        summary.textContent = record.text;
        details.append(kind, heading, summary);
        item.append(details);
        return item;
      }));
    };
    const endpoint = new URL(script.dataset.searchUrl);
    endpoint.searchParams.set("q", query);
    const migrated = new Set([
      "pages/actualite-detail.html", "pages/cloture-budgetaire.html",
      "pages/marche-numerique.html", "pages/actualites.html#videos"
    ]);
    const staticPages = local.filter(record => !migrated.has(record.url));
    renderResults(staticPages);
    fetch(endpoint)
      .then(response => {
        if (!response.ok) throw new Error("Recherche indisponible");
        return response.json();
      })
      .then(result => renderResults(result.dynamic ? [...result.records, ...staticPages] : local))
      .catch(() => {
        document.querySelector("#searchStatus").textContent = "Les contenus gérés en ligne sont temporairement indisponibles.";
      });
  }
}

const navGroups = [...nav.querySelectorAll(".nav-group")];
for (const group of navGroups) {
  group.querySelector("summary").addEventListener("click", () => {
    for (const other of navGroups) {
      if (other !== group) other.open = false;
    }
  });
}
function closeNavGroups() {
  for (const group of navGroups) group.open = false;
}
nav.addEventListener("click", event => {
  if (event.target.closest("a")) {
    closeNavGroups();
    nav.classList.remove("open");
    menu.setAttribute("aria-expanded", "false");
  }
});
document.addEventListener("click", event => {
  if (!nav.contains(event.target)) closeNavGroups();
});
document.addEventListener("keydown", event => {
  if (event.key !== "Escape") return;
  const openGroup = navGroups.find(group => group.open);
  if (openGroup) {
    openGroup.open = false;
    if (nav.contains(document.activeElement)) openGroup.querySelector("summary").focus();
  }
});

const carousel = document.querySelector("[data-carousel]");
if (carousel) {
  const slides = [...carousel.querySelectorAll(".hero-slide")];
  const captions = [...carousel.querySelectorAll(".hero-caption")];
  const controls = carousel.querySelector(".hero-controls");
  const count = carousel.querySelector("[data-slide-count]");
  const playToggle = carousel.querySelector("[data-play]");
  const motionPreference = matchMedia("(prefers-reduced-motion: reduce)");
  let currentSlide = 0;
  let playing = !motionPreference.matches;
  let timer;

  function showSlide(index) {
    slides[currentSlide].classList.remove("is-current");
    captions[currentSlide].hidden = true;
    currentSlide = (index + slides.length) % slides.length;
    slides[currentSlide].classList.add("is-current");
    captions[currentSlide].hidden = false;
    count.textContent = `${currentSlide + 1} / ${slides.length}`;
  }

  function scheduleSlide() {
    clearInterval(timer);
    playToggle.textContent = playing ? "Mettre en pause" : "Lancer le défilement";
    if (playing && !document.hidden) {
      timer = setInterval(() => showSlide(currentSlide + 1), 6500);
    }
  }

  function moveSlide(step) {
    playing = false;
    showSlide(currentSlide + step);
    scheduleSlide();
  }

  controls.hidden = false;
  carousel.querySelector("[data-prev]").addEventListener("click", () => moveSlide(-1));
  carousel.querySelector("[data-next]").addEventListener("click", () => moveSlide(1));
  carousel.querySelector(".hero-captions").addEventListener("focusin", () => {
    playing = false;
    scheduleSlide();
  });
  playToggle.addEventListener("click", () => {
    playing = !playing;
    scheduleSlide();
  });
  document.addEventListener("visibilitychange", scheduleSlide);
  motionPreference.addEventListener("change", event => {
    if (event.matches) {
      playing = false;
      scheduleSlide();
    }
  });
  scheduleSlide();
}

const videoDialog = document.querySelector("#video-dialog");
if (videoDialog && typeof videoDialog.showModal === "function") {
  const player = videoDialog.querySelector("#video-player");
  let trigger;
  for (const link of document.querySelectorAll("[data-video]")) {
    link.addEventListener("click", event => {
      if (event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;
      const videoId = link.dataset.video;
      if (!/^[A-Za-z0-9_-]{11}$/.test(videoId)) return;
      event.preventDefault();
      trigger = link;
      const title = videoDialog.querySelector("h2");
      title.textContent = link.dataset.title || link.getAttribute("aria-label") || "Vidéo du ministère";
      videoDialog.querySelector("p a").href = link.href;
      const iframe = document.createElement("iframe");
      iframe.title = "Lecteur YouTube — " + title.textContent;
      iframe.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
      iframe.allowFullscreen = true;
      iframe.referrerPolicy = "strict-origin-when-cross-origin";
      iframe.src = `https://www.youtube-nocookie.com/embed/${videoId}?autoplay=1&rel=0`;
      player.replaceChildren(iframe);
      videoDialog.showModal();
    });
  }
  videoDialog.addEventListener("close", () => {
    player.replaceChildren();
    trigger?.focus();
  });
}

const masthead = document.querySelector(".sticky-masthead");
if (masthead && typeof ResizeObserver === "function") {
  const syncMastheadHeight = () => {
    const mobileMenuHeight = menu.offsetWidth && nav.classList.contains("open") ? nav.offsetHeight : 0;
    document.documentElement.style.setProperty(
      "--masthead-height", `${masthead.offsetHeight - mobileMenuHeight}px`
    );
  };
  syncMastheadHeight();
  new ResizeObserver(syncMastheadHeight).observe(masthead);
}
