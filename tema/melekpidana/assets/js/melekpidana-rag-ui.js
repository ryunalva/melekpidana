(function () {
  const LOC_KEY = "melekpidana_user_loc_v2";

  function loadLoc() {
    try {
      return JSON.parse(localStorage.getItem(LOC_KEY) || "null") || { label: "", lat: null, lon: null, acc: null };
    } catch (_) {
      return { label: "", lat: null, lon: null, acc: null };
    }
  }

  function saveLoc(loc) {
    try {
      localStorage.setItem(LOC_KEY, JSON.stringify(loc));
    } catch (_) {}
  }

  let locState = loadLoc();

  function boldEyeAndRelated() {
    document.querySelectorAll("img, svg").forEach((el) => {
      if (el.closest("#mp-page-transition-overlay")) return;
      const meta = ((el.getAttribute("alt") || "") + " " + (el.getAttribute("class") || "") + " " + (el.id || "")).toLowerCase();
      const r = el.getBoundingClientRect();
      const isHeroEye = r.width >= 110 && r.width <= 440 && r.height >= 70 && r.height <= 360;
      if (meta.includes("eye") || meta.includes("mata") || isHeroEye) {
        el.classList.add("mp-eye-bold");
        el.querySelectorAll("path, circle, ellipse, rect, polygon, line").forEach((shape) => {
          shape.setAttribute("stroke-width", "3.5");
        });
      }
    });
  }

  function updateMapState(placeLabel, lat, lon, acc) {
    locState = {
      label: placeLabel || locState.label || "",
      lat: typeof lat === "number" ? lat : locState.lat,
      lon: typeof lon === "number" ? lon : locState.lon,
      acc: typeof acc === "number" ? acc : locState.acc
    };
    saveLoc(locState);

    const activeLoc = locState.label || "lokasi kamu saat ini";
    document.querySelectorAll("h1, h2, h3, h4, p, span, div").forEach((el) => {
      if (el.children.length > 2 || el.id === "mp-local-aid-text") return;
      const t = (el.textContent || "").trim();
      if (/bantuan\s*hukum\s*(di\s*)?surabaya/i.test(t) || /^peta\s*bantuan\s*hukum\s*di\s*surabaya$/i.test(t)) {
        el.textContent = el.textContent.replace(/(\bdi\s+)surabaya\b/gi, `$1${activeLoc}`).replace(/\bsurabaya\b/gi, activeLoc);
      }
    });

    const queryText = locState.lat !== null && locState.lon !== null
      ? `LBH bantuan hukum terdekat sekitar ${locState.lat.toFixed(5)}, ${locState.lon.toFixed(5)}`
      : `LBH bantuan hukum kantor hukum terdekat di ${activeLoc}`;
    const qEnc = encodeURIComponent(queryText);

    const openMapsBtn = document.getElementById("mp-open-maps-link");
    if (openMapsBtn) {
      openMapsBtn.href = `https://www.google.com/maps/search/?api=1&query=${qEnc}`;
    }

    const iframe = document.querySelector("iframe[src*='google.com/maps']");
    if (iframe) {
      const centerPart = (locState.lat !== null && locState.lon !== null)
        ? `&ll=${locState.lat},${locState.lon}&z=14`
        : "";
      const nextSrc = `https://www.google.com/maps?q=${qEnc}${centerPart}&output=embed`;
      if (iframe.getAttribute("src") !== nextSrc) iframe.src = nextSrc;
    }

    const txtEl = document.getElementById("mp-local-aid-text");
    if (txtEl) {
      const coordInfo = (locState.lat !== null && locState.lon !== null)
        ? ` (${locState.lat.toFixed(5)}, ${locState.lon.toFixed(5)}${locState.acc ? ` ±${Math.round(locState.acc)}m` : ""})`
        : "";
      const sig = activeLoc + "|" + coordInfo;
      if (txtEl.dataset.sig !== sig) {
        txtEl.dataset.sig = sig;
        txtEl.textContent = "Titik kamu: ";
        const strong = document.createElement("strong");
        strong.style.color = "#ffd557";
        strong.textContent = activeLoc;
        txtEl.appendChild(strong);
        txtEl.appendChild(document.createTextNode(coordInfo));
      }
    }
  }

  function syncLegalAidLocation() { if (document.getElementById('mp-peta-section')) return;
    const headings = Array.from(document.querySelectorAll("h1, h2, h3, h4, p, span, div"));
    const surabayaNodes = headings.filter((el) => {
      if (el.children.length > 2) return false;
      const t = (el.textContent || "").trim();
      return /bantuan\s*hukum\s*(di\s*)?surabaya/i.test(t) || /^peta\s*bantuan\s*hukum\s*di\s*surabaya$/i.test(t);
    });

    const mapTarget =
      document.querySelector("iframe[src*='google.com/maps'], .mp-map-wrap, #mp-map") ||
      (surabayaNodes[0] ? surabayaNodes[0].parentElement : null);

    if (!mapTarget || !mapTarget.parentElement) return;

    if (!document.getElementById("mp-local-aid-bar")) {
      const bar = document.createElement("div");
      bar.id = "mp-local-aid-bar";

      const badge = document.createElement("div");
      badge.className = "mp-user-pin-badge";
      badge.innerHTML =
        `<span class="mp-blue-beacon" aria-hidden="true"></span>` +
        `<span class="mp-person-marker" aria-hidden="true">🧍</span>` +
        `<span id="mp-local-aid-text" class="mp-local-aid-label"></span>`;

      const controls = document.createElement("div");
      controls.style.cssText = "display:flex;flex-wrap:wrap;gap:8px;";

      const locBtn = document.createElement("button");
      locBtn.type = "button";
      locBtn.id = "mp-detect-loc-btn";
      locBtn.className = "mp-gold-btn";
      locBtn.textContent = "📍 Deteksi Lokasi Saya";
      locBtn.style.cssText = "padding:6px 12px;border-radius:8px;font-size:12px;";

      const openMapsBtn = document.createElement("a");
      openMapsBtn.id = "mp-open-maps-link";
      openMapsBtn.className = "mp-gold-btn";
      openMapsBtn.target = "_blank";
      openMapsBtn.rel = "noopener noreferrer";
      openMapsBtn.textContent = "🗺 Buka di Google Maps";
      openMapsBtn.style.cssText = "padding:6px 12px;border-radius:8px;font-size:12px;text-decoration:none;";

      locBtn.addEventListener("click", () => {
        if (!navigator.geolocation) {
          const manual = window.prompt("Masukkan kota atau daerahmu saat ini:", locState.label || "");
          if (manual && manual.trim()) updateMapState(manual.trim(), null, null, null);
          return;
        }
        locBtn.textContent = "⏳ Melacak titik biru...";
        navigator.geolocation.getCurrentPosition(
          async (pos) => {
            const { latitude, longitude, accuracy } = pos.coords;
            let place = `${latitude.toFixed(4)}, ${longitude.toFixed(4)}`;
            try {
              const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}&zoom=12`);
              const data = await res.json();
              const addr = data && data.address ? data.address : {};
              place = addr.suburb || addr.city || addr.town || addr.county || addr.state || place;
            } catch (_) {}
            locBtn.textContent = "📍 Deteksi Lokasi Saya";
            updateMapState(place, latitude, longitude, accuracy);
          },
          () => {
            locBtn.textContent = "📍 Deteksi Lokasi Saya";
            const manual = window.prompt("Izin lokasi belum aktif. Ketik kota atau daerahmu:", locState.label || "");
            if (manual && manual.trim()) updateMapState(manual.trim(), null, null, null);
          },
          { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        );
      });

      controls.appendChild(locBtn);
      controls.appendChild(openMapsBtn);
      bar.appendChild(badge);
      bar.appendChild(controls);
      mapTarget.parentElement.insertBefore(bar, mapTarget);
    }

    updateMapState(locState.label || "lokasi kamu saat ini", locState.lat, locState.lon, locState.acc);
  }

  function setupSeesawPageTransition(){})();
(function () {
  const EXPERTS = [
    {
      topic: "Hak Tersangka & Penyidikan",
      quote: "Perlindungan hak tersangka sejak tahap awal pemeriksaan merupakan indikator utama negara hukum yang berkeadaban.",
      name: "Prof. Dr. Harkristuti Harkrisnowo, S.H., M.A.",
      role: "Guru Besar Hukum Pidana & Hak Asasi Manusia, Universitas Indonesia",
      sourceLabel: "Rujukan KUHAP & Kajian HAM Pidana (BPHN)",
      sourceUrl: "https://jdihn.go.id/"
    },
    {
      topic: "Asas Legalitas & Pemidanaan",
      quote: "Hukum pidana harus dirumuskan secara jelas dan terukur agar warga negara mengetahui batas perbuatan yang dilarang sebelum dijatuhi pidana.",
      name: "Prof. Dr. Eddy O.S. Hiariej, S.H., M.Hum.",
      role: "Guru Besar Hukum Pidana, Universitas Gadjah Mada",
      sourceLabel: "JDIH Nasional — Peraturan Perundang-undangan",
      sourceUrl: "https://jdihn.go.id/"
    },
    {
      topic: "Kejahatan Digital & Bukti Elektronik",
      quote: "Dalam perkara siber dan penipuan daring, ketertelusuran jejak digital serta keabsahan alat bukti elektronik menentukan kekuatan pembuktian.",
      name: "Dr. Sinta Dewi Rosadi, S.H., LL.M.",
      role: "Pakar Hukum Siber & Perlindungan Data, Universitas Padjadjaran",
      sourceLabel: "Portal Informasi Hukum & Regulasi (JDIH)",
      sourceUrl: "https://jdihn.go.id/"
    },
    {
      topic: "Akses Keadilan & Bantuan Hukum",
      quote: "Pendampingan hukum bagi masyarakat tidak mampu bukan sekadar belas kasihan, melainkan hak konstitusional dalam proses peradilan.",
      name: "Tim Pengkajian Hukum & Bantuan Hukum Nasional",
      role: "Badan Pembinaan Hukum Nasional (BPHN)",
      sourceLabel: "BPHN — Layanan & Informasi Bantuan Hukum",
      sourceUrl: "https://bphn.go.id/"
    }
  ];

  let activeTopic = "Semua";

  function renderExpertsSection() {
    const headings = Array.from(document.querySelectorAll("h1, h2, h3, h4"));
    const targetHeading = headings.find((h) => /kata\s+para\s+ahli/i.test((h.textContent || "").trim()));
    if (!targetHeading) return;

    const section = targetHeading.closest("section, article, div") || targetHeading.parentElement;
    if (!section || document.getElementById("mp-experts-explore-box")) return;

    const emptyNotice = Array.from(section.querySelectorAll("p, div")).find((el) =>
      /belum\s+ada\s+kutipan\s+ahli/i.test((el.textContent || "").trim())
    );
    if (emptyNotice) emptyNotice.style.display = "none";

    const box = document.createElement("div");
    box.id = "mp-experts-explore-box";

    const topics = ["Semua", ...Array.from(new Set(EXPERTS.map((x) => x.topic)))];
    const toolbar = document.createElement("div");
    toolbar.className = "mp-experts-toolbar";

    const grid = document.createElement("div");
    grid.className = "mp-experts-grid";

    function drawCards() {
      const list = activeTopic === "Semua" ? EXPERTS : EXPERTS.filter((x) => x.topic === activeTopic);
      grid.innerHTML = list
        .map(
          (item) =>
            `<article class="mp-expert-card">` +
              `<div class="mp-expert-topic">${item.topic}</div>` +
              `<blockquote class="mp-expert-quote">"${item.quote}"</blockquote>` +
              `<div class="mp-expert-meta"><strong style="color:#f5f7fb;">${item.name}</strong><br>${item.role}</div>` +
              `<a class="mp-expert-source" href="${item.sourceUrl}" target="_blank" rel="noopener noreferrer">↗ ${item.sourceLabel}</a>` +
            `</article>`
        )
        .join("");
    }

    topics.forEach((tp) => {
      const b = document.createElement("button");
      b.type = "button";
      b.className = "mp-term-tab" + (tp === activeTopic ? " is-active" : "");
      b.textContent = tp;
      b.style.cssText = "padding:6px 12px;border-radius:8px;font-size:12px;";
      b.addEventListener("click", () => {
        activeTopic = tp;
        toolbar.querySelectorAll("button").forEach((el) => el.classList.toggle("is-active", el.textContent === tp));
        drawCards();
      });
      toolbar.appendChild(b);
    });

    drawCards();
    box.appendChild(toolbar);
    box.appendChild(grid);
    section.appendChild(box);
  }

  function init() {
    renderExpertsSection();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
  setTimeout(init, 300);
})();
