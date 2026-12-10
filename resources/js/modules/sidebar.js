const dfRail=document.querySelector('[data-sidebar]');const dfScrim=document.querySelector('[data-sidebar-overlay]');
const dfRailOpeners=[...document.querySelectorAll('[data-sidebar-open]')];let dfRailLastOpener=null;
const dfRailMedia = window.matchMedia('(max-width: 850px)');
const dfStage = document.querySelector('.df-stage');
const dfSidebarCollapse = document.querySelector('[data-sidebar-collapse]');
const dfSidebarCollapseIcon = dfSidebarCollapse?.querySelector('[data-sidebar-collapse-icon]');
const dfSidebarCollapseKey = 'devflow.sidebar.collapsed';
let dfSidebarIsCollapsed = document.documentElement.dataset.sidebarCollapsed === 'true';
const dfRailScrollKey = 'devflow.sidebar.scrollTop';
const dfRailNavigation = dfRail?.querySelector('nav[aria-label="Navigasi utama"]');
const dfRailNavigationScrollKey = 'devflow.sidebar.navigation.scrollTop';
function dfSaveRailScroll() {
 if (!dfRail) return;
 try { sessionStorage.setItem(dfRailScrollKey, String(dfRail.scrollTop)); } catch {}
 try { if (dfRailNavigation) sessionStorage.setItem(dfRailNavigationScrollKey, String(dfRailNavigation.scrollTop)); } catch {}
}
function dfRestoreRailScroll() {
 if (!dfRail) return;
 try {
  const savedScrollTop = Number(sessionStorage.getItem(dfRailScrollKey));
  if (Number.isFinite(savedScrollTop) && savedScrollTop >= 0) dfRail.scrollTop = savedScrollTop;
 } catch {}
 try {
  const savedNavigationScrollTop = Number(sessionStorage.getItem(dfRailNavigationScrollKey));
  if (dfRailNavigation && Number.isFinite(savedNavigationScrollTop) && savedNavigationScrollTop >= 0) {
   dfRailNavigation.scrollTop = savedNavigationScrollTop;
  }
 } catch {}
}
dfRail?.addEventListener('scroll', dfSaveRailScroll, { passive: true });
dfRailNavigation?.addEventListener('scroll', dfSaveRailScroll, { passive: true });
window.addEventListener('pagehide', dfSaveRailScroll);
window.addEventListener('pageshow', () => window.requestAnimationFrame(dfRestoreRailScroll));
window.requestAnimationFrame(dfRestoreRailScroll);
function dfSyncSidebarCollapse() {
 if (!dfRail || !dfSidebarCollapse) return;
 dfRail.toggleAttribute('data-collapsed', dfSidebarIsCollapsed);
 dfSidebarCollapse.setAttribute('aria-pressed', String(dfSidebarIsCollapsed));
 dfSidebarCollapse.setAttribute('aria-label', dfSidebarIsCollapsed ? 'Perlebar sidebar' : 'Kecilkan sidebar');
 dfSidebarCollapse.setAttribute('title', dfSidebarIsCollapsed ? 'Perlebar sidebar' : 'Kecilkan sidebar');
 dfSidebarCollapseIcon?.classList.toggle('fa-angles-left', !dfSidebarIsCollapsed);
 dfSidebarCollapseIcon?.classList.toggle('fa-angles-right', dfSidebarIsCollapsed);
}
dfSyncSidebarCollapse();
dfSidebarCollapse?.addEventListener('click', () => {
 dfSidebarIsCollapsed = !dfSidebarIsCollapsed;
 document.documentElement.toggleAttribute('data-sidebar-collapsed', dfSidebarIsCollapsed);
 try { localStorage.setItem(dfSidebarCollapseKey, String(dfSidebarIsCollapsed)); } catch {}
 dfSyncSidebarCollapse();
});
function dfSyncRail(open) {
 if (!dfRail) return;
 const mobileOpen = dfRailMedia.matches && open;
 dfRail.inert = dfRailMedia.matches && !open;
 if (dfStage) dfStage.inert = mobileOpen;
 document.body.style.overflow = mobileOpen ? 'hidden' : '';
 dfRail.toggleAttribute('data-open', mobileOpen);
 if (dfScrim) dfScrim.hidden = !mobileOpen;
 dfRailOpeners.forEach((opener)=>opener.setAttribute('aria-expanded', String(mobileOpen)));
}
function dfSetRail(open) {
 if (open) dfRailLastOpener = document.activeElement instanceof HTMLElement ? document.activeElement : dfRailOpeners[0];
 dfSyncRail(open);
 if (open) document.querySelector('[data-sidebar-close]')?.focus();
 else (dfRailLastOpener ?? dfRailOpeners[0])?.focus();
}
dfSyncRail(false);
dfRailMedia.addEventListener('change', () => dfSyncRail(false));
dfRailOpeners.forEach((opener)=>opener.addEventListener('click',()=>dfSetRail(true)));document.querySelector('[data-sidebar-close]')?.addEventListener('click',()=>dfSetRail(false));dfScrim?.addEventListener('click',()=>dfSetRail(false));
document.addEventListener('keydown',event=>{
 if (!dfRail?.hasAttribute('data-open')) return;
 if (event.key === 'Escape') { dfSetRail(false); return; }
 if (event.key !== 'Tab') return;
 const focusable = [...dfRail.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')].filter((element) => !element.hidden);
 const first = focusable[0]; const last = focusable.at(-1);
 if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
 else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
});
// Context navigation marks the currently selected section without mutating app data.
document.querySelectorAll('.df-project-nav a[href^="#"]').forEach(anchor=>anchor.addEventListener('click',()=>{document.querySelectorAll('.df-project-nav a').forEach(link=>link.removeAttribute('aria-current'));anchor.setAttribute('aria-current','location')}));
