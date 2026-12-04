document.addEventListener("DOMContentLoaded", () => {
  const menu = document.querySelector(".menu-btn");
  const nav = document.querySelector(".navlinks");
  if (menu && nav) {
    menu.addEventListener("click", () => {
      const open = nav.classList.toggle("show");
      menu.setAttribute("aria-expanded", String(open));
      menu.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    });
    nav.querySelectorAll("a").forEach(a => a.addEventListener("click", () => {
      nav.classList.remove("show");
      menu.setAttribute("aria-expanded","false");
      menu.setAttribute("aria-label","Open menu");
    }));
  }

  const box = document.querySelector(".lightbox");
  const big = box?.querySelector("img");
  const close = box?.querySelector("button");
  document.querySelectorAll(".gallery img, .achievement img").forEach(img => {
    img.addEventListener("click", () => {
      if (!box || !big) return;
      big.src = img.currentSrc || img.src;
      big.alt = img.alt || "Expanded school image";
      box.classList.add("show");
      box.setAttribute("aria-hidden","false");
      close?.focus();
    });
  });
  const hideBox = () => { box?.classList.remove("show"); box?.setAttribute("aria-hidden","true"); };
  close?.addEventListener("click", hideBox);
  box?.addEventListener("click", e => { if (e.target === box) hideBox(); });
  document.addEventListener("keydown", e => { if (e.key === "Escape") hideBox(); });

  const top = document.getElementById("back-to-top");
  if (top) {
    const updateTop = () => { top.hidden = window.scrollY < 450; };
    window.addEventListener("scroll", updateTop, {passive:true});
    updateTop();
    top.addEventListener("click", () => window.scrollTo({top:0,behavior:"smooth"}));
  }

  document.querySelectorAll("img").forEach(img => {
    if (!img.hasAttribute("loading")) img.loading = "lazy";
    if (!img.hasAttribute("decoding")) img.decoding = "async";
  });
});
