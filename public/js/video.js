// Shared video-player utilities — no Blade/PHP expressions

function formatTime(s) {
  if (isNaN(s) || s == null) return '0:00';
  return Math.floor(s / 60) + ':' + String(Math.floor(s % 60)).padStart(2, '0');
}

function openModal(id)  { document.getElementById(id)?.classList.add('open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }
function bindModal(modalId, openBtnId, closeBtnId, cancelBtnId) {
  document.getElementById(openBtnId)?.addEventListener('click', () => openModal(modalId));
  document.getElementById(closeBtnId)?.addEventListener('click', () => closeModal(modalId));
  document.getElementById(cancelBtnId)?.addEventListener('click', () => closeModal(modalId));
  document.getElementById(modalId)?.addEventListener('click', e => { if (e.target.id === modalId) closeModal(modalId); });
}

document.addEventListener('DOMContentLoaded', function () {

  // ---- Sidebar ----
  const sidebar = document.getElementById('eventsSidebar');
  if (sidebar) {
    let sidebarHover = false, sidebarRequested = false;

    window.openSidebar = function (mode) {
      sidebar.classList.add('open');
      sidebarRequested = true;
      switchTab(mode === 'review' ? 'review' : 'official');
    };
    window.closeSidebar = function () {
      sidebar.classList.remove('open');
      sidebarRequested = false;
    };

    document.querySelectorAll('[data-open-sidebar]').forEach(btn =>
      btn.addEventListener('click', () => window.openSidebar(btn.dataset.openSidebar))
    );
    document.getElementById('closeSidebar')?.addEventListener('click', window.closeSidebar);

    sidebar.addEventListener('mouseenter', () => { sidebarHover = true; });
    sidebar.addEventListener('mouseleave', () => {
      sidebarHover = false;
      setTimeout(() => { if (!sidebarHover && sidebarRequested) window.closeSidebar(); }, 150);
    });
  }

  // ---- Tabs ----
  const tabButtons  = document.querySelectorAll('.tab-button');
  const tabPanelMap = {
    official: document.getElementById('tab-official'),
    review:   document.getElementById('tab-review'),
  };

  window.switchTab = function (tab) {
    tabButtons.forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
    Object.keys(tabPanelMap).forEach(k => tabPanelMap[k]?.classList.toggle('active', k === tab));
  };
  tabButtons.forEach(btn => btn.addEventListener('click', () => window.switchTab(btn.dataset.tab)));

  // ---- Event-item seek ----
  ['officialEvents', 'reviewEvents'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener('click', e => {
      const item = e.target.closest('.event-item');
      if (!item) return;
      if (typeof seekWithOptionalSegment === 'function') {
        seekWithOptionalSegment(
          parseFloat(item.dataset.timeStart || 0),
          parseFloat(item.dataset.timeEnd  || 'NaN')
        );
      }
    });
  });

  // ---- Description toggle ----
  const descBody  = document.getElementById('descriptionBody');
  const descLabel = document.getElementById('descriptionToggleLabel');
  const descIcon  = document.getElementById('descriptionToggleIcon');
  document.getElementById('toggleDescription')?.addEventListener('click', () => {
    const open = descBody.classList.toggle('open');
    descLabel.textContent = open ? 'Hide description' : 'Show description';
    descIcon.textContent  = open ? '▲' : '▼';
  });

  // ---- Comment timestamp type buttons ----
  document.querySelectorAll('.comment-timestamp-type button').forEach(btn => {
    btn.addEventListener('click', function () {
      this.closest('.comment-timestamp-type').querySelectorAll('button').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // ---- Emoji select ----
  document.querySelectorAll('.emoji-select button').forEach(btn => {
    btn.addEventListener('click', function () {
      this.closest('.emoji-select').querySelectorAll('button').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // ---- Modals ----
  bindModal('commentModal', 'openCommentModal',          'closeCommentModal', 'cancelCommentModal');
  bindModal('shareModal',   'shareVideoBtn',             'closeShareModal',   'cancelShareModal');
  bindModal('pointsModal',  'openPointsModal',           'closePointsModal',  'cancelPointsModal');
  bindModal('coachModal',   'openCoachModalFromSidebar', 'closeCoachModal',   'cancelCoachModal');

});
