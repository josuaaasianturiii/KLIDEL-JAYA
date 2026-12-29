// Klinik Maristella Application Core JS

document.addEventListener('DOMContentLoaded', () => {
  // Elements
  const searchInput = document.getElementById('search-input');
  const mobileSearchInput = document.getElementById('mobile-search-input');
  const desktopChips = document.querySelectorAll('.desktop-chip');
  const mobileChips = document.querySelectorAll('.mobile-chip');
  const doctorCards = document.querySelectorAll('.doctor-card');
  const toastEl = document.getElementById('app-toast');

  // Booking panel elements (Desktop & Mobile)
  const pavEl = document.getElementById('pav');
  const pnEl = document.getElementById('pn');
  const psEl = document.getElementById('ps');
  const prEl = document.getElementById('pr');
  const ppEl = document.getElementById('pp');
  const pavAvailEl = document.getElementById('pav-avail');
  const pavExpEl = document.getElementById('pav-exp');
  const pavPatientsEl = document.getElementById('pav-patients');

  // Mobile Bottom Sheet
  const mobileSheet = document.getElementById('mobile-detail-sheet');
  const mobileSheetBackdrop = document.getElementById('mobile-sheet-backdrop');
  const mobileSheetClose = document.getElementById('mobile-sheet-close');
  const mpavEl = document.getElementById('m-pav');
  const mpnEl = document.getElementById('m-pn');
  const mpsEl = document.getElementById('m-ps');
  const mprEl = document.getElementById('m-pr');
  const mppEl = document.getElementById('m-pp');
  const mpavAvailEl = document.getElementById('m-pav-avail');
  const mpavExpEl = document.getElementById('m-pav-exp');
  const mpavPatientsEl = document.getElementById('m-pav-patients');

  // State
  let currentCategory = 'all';
  let searchQuery = '';
  
  const initialActiveDay = document.querySelector('.day-pill.active:not(.disabled)') || document.querySelector('.day-pill:not(.disabled)');
  let selectedDate = initialActiveDay ? initialActiveDay.dataset.date : String(new Date().getDate()).padStart(2, '0');
  let selectedDayName = initialActiveDay ? initialActiveDay.dataset.day : 'Rab';
  let selectedFullDate = initialActiveDay ? initialActiveDay.dataset.fullDate : (new Date().toISOString().split('T')[0]);
  let selectedIsToday = initialActiveDay ? (initialActiveDay.dataset.isToday === '1') : true;

  const initialActiveSlot = document.querySelector('.slot-pill.active:not(.disabled)') || document.querySelector('.slot-pill:not(.disabled)');
  let selectedTime = initialActiveSlot ? initialActiveSlot.dataset.time : '13:00';
  let weekOffset = 0;
  let currentDoctor = null;

  // Initial Selected Doctor from currently selected card
  const selectedCard = document.querySelector('.doctor-card.selected') || document.querySelector('.doctor-card');
  if (selectedCard) {
    currentDoctor = extractDoctorData(selectedCard);
  }

  function extractDoctorData(card) {
    return {
      id: card.dataset.id,
      name: card.dataset.name,
      specialty: card.dataset.specialty,
      category: card.dataset.category,
      rating: card.dataset.rating,
      price: card.dataset.price,
      initials: card.dataset.initials,
      image: card.dataset.image,
      availability: card.dataset.availability || '09:00 - 20:00 WIB',
      experience: card.dataset.experience || '10 years',
      patients: card.dataset.patients || '3.5k Up',
    };
  }

  // Toast Helper
  let toastTimer = null;
  function showToast(message, iconSvg = '') {
    if (!toastEl) return;
    toastEl.innerHTML = iconSvg ? `<span class="toast-icon">${iconSvg}</span> <span>${message}</span>` : `<span>${message}</span>`;
    toastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastEl.classList.remove('show');
    }, 2800);
  }
  window.showToast = showToast;

  // Weighted Symptom-to-Specialty Matching Map (Comprehensive Indonesian Medical Terms)
  const SYMPTOM_CATEGORY_RULES = [
    {
      category: 'Cardiologist',
      label: 'Jantung & Pembuluh Darah (Kardiologi)',
      weights: {
        'jantung': 4, 'nyeri dada': 4, 'dada tertekan': 4, 'dada sebelah kiri': 4,
        'dada panas': 3, 'angina': 4, 'aritmia': 4, 'berdebar': 3, 'debar': 3,
        'palpitasi': 3, 'sesak napas': 3, 'sesak': 2, 'napas pendek': 3, 'engap': 2,
        'ngos-ngosan': 2, 'susah bernapas': 3, 'hipertensi': 3, 'darah tinggi': 3,
        'tensi tinggi': 3, 'tensi': 2, 'darah rendah': 2, 'hipotensi': 2,
        'kolesterol': 3, 'pingsan': 2, 'keringat dingin': 2, 'mudah lelah': 2, 'cepat lelah': 2,
        'dada': 2
      }
    },
    {
      category: 'Neurologist',
      label: 'Saraf & Otak (Neurologi)',
      weights: {
        'saraf kejepit': 4, 'saraf': 4, 'neurologi': 4, 'stroke': 4, 'kejang': 4,
        'epilepsi': 4, 'vertigo': 4, 'migrain': 4, 'pusing berputar': 4,
        'sakit kepala': 3, 'kepala berdenyut': 3, 'kepala berat': 3, 'kepala': 2,
        'pusing': 3, 'puyeng': 3, 'kesemutan': 3, 'kebas': 3, 'baal': 3,
        'mati rasa': 3, 'tremor': 3, 'gemetar': 3, 'kedutan': 2, 'pelo': 4,
        'cadel': 3, 'lemah sebelah': 4, 'sempoyongan': 3, 'insomnia': 3,
        'susah tidur': 3, 'gangguan tidur': 3, 'pelupa': 2, 'pikun': 2,
        'mual': 1, 'demam': 1
      }
    },
    {
      category: 'Orthopedist',
      label: 'Tulang, Sendi & Otot (Ortopedi)',
      weights: {
        'ortopedi': 4, 'patah tulang': 4, 'tulang patah': 4, 'retak': 3, 'fraktur': 4,
        'dislokasi': 4, 'tulang': 3, 'sendi': 3, 'nyeri sendi': 4, 'radang sendi': 4,
        'pengapuran': 3, 'asam urat': 3, 'rematik': 3, 'keseleo': 4, 'terkilir': 4,
        'salah urat': 3, 'cedera': 3, 'lutut': 3, 'sakit pinggang': 3, 'pinggang': 3,
        'nyeri punggung': 3, 'punggung': 3, 'boyok': 3, 'bahu kaku': 3, 'bahu': 2,
        'engkel': 3, 'pergelangan': 2, 'tumit': 2, 'otot': 2, 'kram': 2,
        'pegal': 2, 'kaku': 2, 'bengkak': 2, 'jatuh': 2, 'benturan': 2,
        'nyeri kaki': 2, 'nyeri tangan': 2, 'susah jalan': 2
      }
    }
  ];

  function matchSymptomToCategory(text) {
    const q = (text || '').trim().toLowerCase();
    if (!q) return null;

    let bestRule = null;
    let bestScore = 0;
    let bestMatchedKeywords = [];

    for (const rule of SYMPTOM_CATEGORY_RULES) {
      let score = 0;
      const hits = [];
      for (const [kw, weight] of Object.entries(rule.weights)) {
        if (q.includes(kw)) {
          score += weight;
          hits.push(kw);
        }
      }
      if (score > bestScore) {
        bestScore = score;
        bestRule = rule;
        bestMatchedKeywords = hits;
      }
    }

    if (!bestRule) return null;
    return {
      category: bestRule.category,
      label: bestRule.label,
      matchedKeywords: bestMatchedKeywords.slice(0, 3)
    };
  }

  function findDoctorCardByCategory(category) {
    return Array.from(doctorCards).find(c => c.dataset.category === category) || null;
  }

  // Filter Doctors (supports name, specialty, AND symptom/keluhan matching)
  function filterDoctors() {
    let visibleCount = 0;
    const matchedSymptomRule = searchQuery ? matchSymptomToCategory(searchQuery) : null;
    const recBanner = document.getElementById('symptom-recommendation-banner');
    const recTitle = document.getElementById('symptom-rec-title');
    const recDesc = document.getElementById('symptom-rec-desc');

    let firstMatchedCard = null;

    doctorCards.forEach(card => {
      const matchCat = currentCategory === 'all' || card.dataset.category === currentCategory;
      const haystack = (card.dataset.name + ' ' + card.dataset.specialty + ' ' + card.dataset.category).toLowerCase();
      const matchDirect = !searchQuery || haystack.includes(searchQuery);
      const matchSymptom = matchedSymptomRule && card.dataset.category === matchedSymptomRule.category;
      const matchSearch = matchDirect || matchSymptom;

      if (matchCat && matchSearch) {
        card.style.display = '';
        visibleCount++;
        if (matchSymptom && !firstMatchedCard) {
          firstMatchedCard = card;
        }
      } else {
        card.style.display = 'none';
      }
    });

    if (searchQuery && visibleCount === 0) {
      // General complaint not tied to one specialist: keep doctors visible & route to initial consultation
      doctorCards.forEach(card => {
        card.style.display = '';
        visibleCount++;
      });
    }

    if (recBanner) {
      if (matchedSymptomRule && firstMatchedCard) {
        recBanner.classList.remove('hidden');
        const kwInfo = matchedSymptomRule.matchedKeywords?.length
          ? `Gejala terdeteksi: ${matchedSymptomRule.matchedKeywords.join(', ')}`
          : `Keluhan: "${searchQuery}"`;
        if (recTitle) recTitle.textContent = `Dokter Disesuaikan: ${firstMatchedCard.dataset.name} (${matchedSymptomRule.label})`;
        if (recDesc) recDesc.textContent = `${kwInfo} — sistem otomatis menyesuaikan dokter spesialis.`;

        // Automatically select the matched specialist so booking & right panel stay in sync
        if (String(currentDoctor?.id) !== String(firstMatchedCard.dataset.id)) {
          selectDoctor(firstMatchedCard);
          updateMobileSheet(currentDoctor);
        }
      } else if (searchQuery) {
        const activeCard = document.querySelector('.doctor-card.selected') || doctorCards[0];
        if (activeCard) {
          recBanner.classList.remove('hidden');
          if (recTitle) recTitle.textContent = `Konsultasi Awal: ${activeCard.dataset.name}`;
          if (recDesc) recDesc.textContent = `Keluhan "${searchQuery}" tercatat untuk skrining awal dan penyesuaian penanganan dokter.`;
        } else {
          recBanner.classList.add('hidden');
        }
      } else {
        recBanner.classList.add('hidden');
      }
    }

    // Handle mobile auto-matched status pill
    const mobileStatus = document.getElementById('mobile-symptom-status');
    const mobileStatusText = document.getElementById('mobile-symptom-status-text');
    if (mobileStatus && mobileStatusText) {
      if (matchedSymptomRule && firstMatchedCard) {
        mobileStatus.classList.remove('hidden');
        mobileStatusText.textContent = `Cocok: ${firstMatchedCard.dataset.name}`;
      } else if (searchQuery) {
        const activeCard = document.querySelector('.doctor-card.selected') || doctorCards[0];
        if (activeCard) {
          mobileStatus.classList.remove('hidden');
          mobileStatusText.textContent = `Konsultasi awal: ${activeCard.dataset.name}`;
        }
      } else {
        mobileStatus.classList.add('hidden');
      }
    }

    // Handle empty state message
    const emptyState = document.getElementById('doctors-empty');
    if (emptyState) {
      emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
    }
  }

  const mobileClearBtn = document.getElementById('mobile-symptom-clear');
  if (mobileClearBtn) {
    mobileClearBtn.addEventListener('click', () => {
      document.querySelectorAll('.quick-keluhan-chip').forEach(c => c.classList.remove('active'));
      syncKeluhanInputs('');
    });
  }

  const recClearBtn = document.getElementById('symptom-rec-clear');
  const panelKeluhanInput = document.getElementById('panel-keluhan-input');
  const mobilePanelKeluhanInput = document.getElementById('mobile-panel-keluhan-input');

  function syncKeluhanInputs(rawVal, sourceEl = null) {
    searchQuery = (rawVal || '').trim().toLowerCase();
    [searchInput, mobileSearchInput, panelKeluhanInput, mobilePanelKeluhanInput].forEach(el => {
      if (el && el !== sourceEl) el.value = rawVal || '';
    });
    filterDoctors();
  }

  if (recClearBtn) {
    recClearBtn.addEventListener('click', () => {
      document.querySelectorAll('.quick-keluhan-chip').forEach(c => c.classList.remove('active'));
      syncKeluhanInputs('');
    });
  }

  const recBookBtn = document.getElementById('symptom-rec-book');
  if (recBookBtn) {
    recBookBtn.addEventListener('click', () => {
      if (currentDoctor?.id && currentDoctorLeaves[String(currentDoctor.id)]) {
        const leave = currentDoctorLeaves[String(currentDoctor.id)];
        const reason = leave?.reason ? ` (${leave.reason})` : '';
        showToast(`Dokter sedang izin praktik pada tanggal ini${reason}. Silakan pilih tanggal atau dokter lain.`, '⚠️');
        return;
      }
      if (regSymptoms && searchQuery && !regSymptoms.value.trim()) {
        regSymptoms.value = panelKeluhanInput?.value.trim() || searchInput?.value.trim() || mobileSearchInput?.value.trim() || '';
      }
      openBookingModal();
    });
  }

  document.querySelectorAll('.quick-keluhan-chip').forEach(chip => {
    chip.addEventListener('click', () => {
      const keluhan = chip.dataset.keluhan || '';
      const isSame = searchQuery === keluhan.toLowerCase();
      document.querySelectorAll('.quick-keluhan-chip').forEach(c => c.classList.remove('active'));

      if (isSame || !keluhan) {
        syncKeluhanInputs('');
      } else {
        chip.classList.add('active');
        syncKeluhanInputs(keluhan);
      }
    });
  });

  // Complaint Input Handling (Top Search, Desktop Panel, Mobile)
  [searchInput, mobileSearchInput, panelKeluhanInput, mobilePanelKeluhanInput].forEach(el => {
    if (!el) return;
    el.addEventListener('input', (e) => {
      document.querySelectorAll('.quick-keluhan-chip').forEach(c => c.classList.remove('active'));
      syncKeluhanInputs(e.target.value, el);
    });
  });

  // Update Detail Panel (Desktop)
  function updateDesktopPanel(doc) {
    if (!doc) return;
    const pavImg = document.getElementById('pav-img');
    if (pavImg && doc.image) {
      pavImg.src = doc.image;
      pavImg.alt = doc.name;
    }
    if (pavEl) pavEl.textContent = doc.initials;
    if (pnEl) pnEl.textContent = doc.name;
    if (psEl) psEl.textContent = doc.specialty;
    if (prEl) prEl.textContent = doc.rating;
    if (ppEl) ppEl.innerHTML = `${doc.price} <span style="font-size:11px;font-weight:400;color:var(--color-text-muted)">/sesi</span>`;
    if (pavAvailEl) pavAvailEl.textContent = doc.availability;
    if (pavExpEl) pavExpEl.textContent = doc.experience;
    if (pavPatientsEl) pavPatientsEl.textContent = doc.patients;
  }

  // Update Detail Sheet (Mobile)
  function updateMobileSheet(doc) {
    if (!doc) return;
    const mpavImg = document.getElementById('m-pav-img');
    if (mpavImg && doc.image) {
      mpavImg.src = doc.image;
      mpavImg.alt = doc.name;
    }
    if (mpavEl) mpavEl.textContent = doc.initials;
    if (mpnEl) mpnEl.textContent = doc.name;
    if (mpsEl) mpsEl.textContent = doc.specialty;
    if (mprEl) mprEl.textContent = doc.rating;
    if (mppEl) mppEl.innerHTML = `${doc.price} <span style="font-size:11px;font-weight:400;color:var(--color-text-muted)">/sesi</span>`;
    if (mpavAvailEl) mpavAvailEl.textContent = doc.availability;
    if (mpavExpEl) mpavExpEl.textContent = doc.experience;
    if (mpavPatientsEl) mpavPatientsEl.textContent = doc.patients;
  }

  function openMobileSheet() {
    if (mobileSheet && mobileSheetBackdrop) {
      mobileSheet.classList.add('open');
      mobileSheetBackdrop.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeMobileSheet() {
    if (mobileSheet && mobileSheetBackdrop) {
      mobileSheet.classList.remove('open');
      mobileSheetBackdrop.classList.remove('open');
      document.body.style.overflow = '';
    }
  }

  if (mobileSheetClose) mobileSheetClose.addEventListener('click', closeMobileSheet);
  if (mobileSheetBackdrop) mobileSheetBackdrop.addEventListener('click', closeMobileSheet);

  function selectDoctor(card) {
    if (!card) return;
    const targetId = String(card.dataset.id || '');
    doctorCards.forEach(c => {
      if (targetId && String(c.dataset.id || '') === targetId) {
        c.classList.add('selected');
      } else {
        c.classList.remove('selected');
      }
    });

    currentDoctor = extractDoctorData(card);
    updateDesktopPanel(currentDoctor);
    updateMobileSheet(currentDoctor);
    updateDoctorLeaveUI(currentDoctorLeaves);
    syncBookedSlotsForDoctorAndDate();
  }

  doctorCards.forEach(card => {
    card.addEventListener('click', () => {
      selectDoctor(card);
      if (window.innerWidth < 1024) {
        openMobileSheet(currentDoctor);
      }
    });
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        selectDoctor(card);
        if (window.innerWidth < 1024) {
          openMobileSheet(currentDoctor);
        }
      }
    });
  });

  // ==========================================
  // Real-Time Date & Daily Queue Picker Logic
  // ==========================================
  const dayNamesShort = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
  const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  let dailyQueueSummary = {
    active_count: 0,
    waiting_count: 0,
    next_queue_number: '-',
    by_hour: {}
  };
  let currentDoctorLeaves = {};

  function updateBookingModeUI() {
    ['desktop', 'mobile'].forEach(prefix => {
      const queuePanel = document.getElementById(`${prefix}-queue-mode-panel`);
      const hourlyPanel = document.getElementById(`${prefix}-hourly-mode-panel`);
      if (queuePanel) queuePanel.classList.toggle('hidden', !selectedIsToday);
      if (hourlyPanel) hourlyPanel.classList.toggle('hidden', selectedIsToday);
    });

    if (modalDocSchedule) {
      modalDocSchedule.textContent = selectedIsToday
        ? `${selectedDayName} ${selectedDate} · Antrean Klinik`
        : `${selectedDayName} ${selectedDate} · ${selectedTime} WIB`;
    }
  }

  function renderDailyQueueBanner() {
    const count = Number(dailyQueueSummary?.active_count || 0);
    const nextNo = dailyQueueSummary?.next_queue_number || '-';
    const dateLabel = selectedIsToday ? 'Hari Ini (Antrean Klinik)' : `${selectedDayName} ${selectedDate}`;

    ['desktop-daily-queue-info', 'mobile-daily-queue-info', 'modal-daily-queue-info'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.innerHTML = count > 0
        ? `Antrean <b>${dateLabel}</b>: <b>${count} pasien</b> terdaftar · Estimasi No. Antrean Anda: <span class="px-1.5 py-0.5 rounded bg-[#012D68] text-white font-bold">${nextNo}</span>`
        : `Antrean <b>${dateLabel}</b>: <b>Belum ada antrean</b> · Estimasi No. Antrean Anda: <span class="px-1.5 py-0.5 rounded bg-[#012D68] text-white font-bold">${nextNo}</span>`;
    });

    updateBookingModeUI();
  }

  function updateDoctorLeaveUI(doctorLeaves) {
    const leaves = doctorLeaves && typeof doctorLeaves === 'object' ? doctorLeaves : {};
    currentDoctorLeaves = leaves;

    document.querySelectorAll('.doctor-card').forEach(card => {
      const docId = String(card.dataset.id || card.dataset.doctorId || '');
      const leaveInfo = docId ? (leaves[docId] || null) : null;
      const isLeave = Boolean(leaveInfo);
      const isMobileRow = Boolean(card.closest('#mobile-doctors-list'));

      card.classList.toggle('opacity-60', isLeave);

      let badge = card.querySelector('.doctor-leave-badge');
      if (isLeave) {
        if (!badge) {
          badge = document.createElement('span');
          badge.className = isMobileRow
            ? 'doctor-leave-badge inline-flex items-center mt-1 ml-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-bold align-middle'
            : 'doctor-leave-badge absolute top-2.5 left-2.5 z-30 inline-flex items-center px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 border border-amber-300 shadow-xs text-[10.5px] font-bold pointer-events-none';
          badge.textContent = 'Sedang Izin';

          const target = isMobileRow ? card.querySelector('.flex-1') : card;
          if (target) {
            const specialtyBadge = isMobileRow ? target.querySelector('span') : null;
            if (specialtyBadge && specialtyBadge.parentElement === target) {
              specialtyBadge.insertAdjacentElement('afterend', badge);
            } else {
              target.appendChild(badge);
            }
          }
        }
        badge.title = leaveInfo?.reason ? `Alasan: ${leaveInfo.reason}` : 'Dokter sedang izin praktik';
      } else if (badge) {
        badge.remove();
      }
    });

    const curId = currentDoctor?.id ? String(currentDoctor.id) : '';
    const currentLeave = curId ? (leaves[curId] || null) : null;

    document.querySelectorAll('.btn-book-session').forEach(btn => {
      if (!btn.dataset.defaultLabel) {
        btn.dataset.defaultLabel = btn.textContent.trim() || 'Buat Janji Temu';
      }
      if (currentLeave) {
        btn.disabled = true;
        btn.classList.add('opacity-50', 'cursor-not-allowed');
        btn.textContent = 'Dokter Sedang Izin';
      } else {
        btn.disabled = false;
        btn.classList.remove('opacity-50', 'cursor-not-allowed');
        btn.textContent = btn.dataset.defaultLabel;
      }
    });

    const recBook = document.getElementById('symptom-rec-book');
    if (recBook) {
      if (!recBook.dataset.defaultLabel) {
        recBook.dataset.defaultLabel = recBook.textContent.trim() || 'Buat Janji';
      }
      recBook.disabled = Boolean(currentLeave);
      recBook.classList.toggle('opacity-50', Boolean(currentLeave));
      recBook.classList.toggle('cursor-not-allowed', Boolean(currentLeave));
      recBook.textContent = currentLeave ? 'Sedang Izin' : recBook.dataset.defaultLabel;
    }

    const confirmBtn = document.getElementById('btn-confirm-booking');
    if (confirmBtn && confirmBtn.dataset.submitting !== '1') {
      if (!confirmBtn.dataset.defaultHtml) {
        confirmBtn.dataset.defaultHtml = confirmBtn.innerHTML;
      }
      if (currentLeave) {
        confirmBtn.disabled = true;
        confirmBtn.classList.add('opacity-50', 'cursor-not-allowed');
        confirmBtn.textContent = 'Dokter Sedang Izin';
      } else {
        confirmBtn.disabled = false;
        confirmBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        confirmBtn.innerHTML = confirmBtn.dataset.defaultHtml;
      }
    }

    if (currentLeave) {
      const reasonText = currentLeave.reason ? ` (${escapeHtml(currentLeave.reason)})` : '';
      const msg = `<span class="text-rose-700 font-semibold">Dokter sedang izin praktik pada tanggal ini${reasonText}. Silakan pilih tanggal atau dokter lain.</span>`;
      ['desktop-daily-queue-info', 'mobile-daily-queue-info', 'modal-daily-queue-info'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.innerHTML = msg;
      });
    }
  }

  async function syncBookedSlotsForDoctorAndDate() {
    if (!currentDoctor?.id || !selectedFullDate) return;
    try {
      const baseUrl = window.clinicRoutes?.calendarData || '/calendar/data';
      const url = `${baseUrl}?doctor_id=${encodeURIComponent(currentDoctor.id)}&date=${encodeURIComponent(selectedFullDate)}`;
      const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return;
      const data = await res.json();
      const dqMap = data.daily_queues || {};
      const docQueue = dqMap[currentDoctor.id] || dqMap[String(currentDoctor.id)] || null;

      if (docQueue) {
        dailyQueueSummary = docQueue;
      } else {
        const bookings = Array.isArray(data.bookings) ? data.bookings : [];
        const active = bookings.filter(b => b.status !== 'cancelled' && b.status !== 'batal');
        const byHour = {};
        active.forEach(b => {
          const hk = (b.jam_mulai || b.booking_time || '09:00').slice(0, 2) + ':00';
          byHour[hk] = (byHour[hk] || 0) + 1;
        });
        dailyQueueSummary = {
          active_count: active.length,
          waiting_count: active.length,
          next_queue_number: `#${active.length + 1}`,
          by_hour: byHour
        };
      }

      renderDailyQueueBanner();
      updateDoctorLeaveUI(data.doctor_leaves || {});
      updateTimeSlotsAvailability(selectedIsToday);
    } catch (_) {
      // Non-blocking UI sync
    }
  }

  function updateTimeSlotsAvailability(isToday) {
    const currentHour = new Date().getHours();
    const allSlotPills = document.querySelectorAll('.slot-pill');
    const byHour = dailyQueueSummary?.by_hour || {};
    let firstValidSlot = null;
    let currentSelectedValid = false;

    allSlotPills.forEach(pill => {
      const slotHour = parseInt(pill.dataset.hour, 10);
      const slotTime = pill.dataset.time;
      const queueAtHour = Number(byHour[slotTime] || 0);
      const isPast = isToday && (slotHour <= currentHour);

      if (isPast) {
        pill.classList.add('disabled', 'opacity-40', 'cursor-not-allowed', 'pointer-events-none');
        pill.classList.remove('active');
        pill.setAttribute('disabled', 'disabled');
        pill.setAttribute('aria-disabled', 'true');
        pill.dataset.isPast = '1';
        pill.dataset.isBooked = '0';
        pill.title = 'Jam ini sudah terlewati';
        pill.innerHTML = `${slotTime}`;
      } else {
        pill.classList.remove('disabled', 'opacity-40', 'cursor-not-allowed', 'pointer-events-none');
        pill.removeAttribute('disabled');
        pill.removeAttribute('aria-disabled');
        pill.dataset.isPast = '0';
        pill.dataset.isBooked = '0';
        pill.title = queueAtHour > 0
          ? `${slotTime} WIB · ${queueAtHour} pasien di jam ini (tetap bisa mendaftar antrean harian)`
          : `${slotTime} WIB · Tersedia untuk antrean harian`;
        pill.innerHTML = queueAtHour > 0
          ? `<span class="block leading-tight">${slotTime}</span><small class="block text-[9px] font-semibold opacity-80 leading-tight">${queueAtHour} antrean</small>`
          : `${slotTime}`;

        if (!firstValidSlot) firstValidSlot = slotTime;
        if (slotTime === selectedTime) currentSelectedValid = true;
      }
    });

    if (!currentSelectedValid && firstValidSlot) {
      selectedTime = firstValidSlot;
    }

    allSlotPills.forEach(pill => {
      if (pill.dataset.time === selectedTime && pill.dataset.isPast !== '1') {
        pill.classList.add('active');
      } else {
        pill.classList.remove('active');
      }
    });
  }

  syncBookedSlotsForDoctorAndDate();

  function handleDayPillClick(btn) {
    if (btn.disabled || btn.classList.contains('disabled') || btn.dataset.isPast === '1') {
      const msg = btn.dataset.isWithinLeadGap === '1'
        ? 'Booking per jam minimal 3 hari sebelum kedatangan (H-3). Untuk hari ini, gunakan Antrean Klinik.'
        : 'Tanggal ini tidak tersedia untuk dibooking.';
      showToast(msg, '⚠️');
      return;
    }

    selectedDate = btn.dataset.date;
    selectedDayName = btn.dataset.day;
    selectedFullDate = btn.dataset.fullDate;
    selectedIsToday = (btn.dataset.isToday === '1');

    document.querySelectorAll('.day-pill').forEach(b => {
      if (b.dataset.fullDate === selectedFullDate && !b.disabled && b.dataset.isPast !== '1') {
        b.classList.add('active');
      } else {
        b.classList.remove('active');
      }
    });

    updateBookingModeUI();
    updateTimeSlotsAvailability(selectedIsToday);
    syncBookedSlotsForDoctorAndDate();
  }

  function handleSlotPillClick(btn) {
    if (btn.disabled || btn.classList.contains('disabled') || btn.dataset.isPast === '1') {
      showToast('Jam konsultasi ini sudah terlewati.', '⚠️');
      return;
    }

    selectedTime = btn.dataset.time;
    document.querySelectorAll('.slot-pill').forEach(b => {
      if (b.dataset.time === selectedTime && b.dataset.isPast !== '1') {
        b.classList.add('active');
      } else {
        b.classList.remove('active');
      }
    });

    if (modalDocSchedule) {
      modalDocSchedule.textContent = `${selectedDayName} ${selectedDate} · ${selectedTime} WIB`;
    }
  }

  function renderCalendarWeek(offset) {
    weekOffset = offset;
    const now = new Date();
    const todayStr = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
    const minHourlyObj = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 3);
    const minHourlyStr = `${minHourlyObj.getFullYear()}-${String(minHourlyObj.getMonth() + 1).padStart(2, '0')}-${String(minHourlyObj.getDate()).padStart(2, '0')}`;
    const maxDateObj = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 14);
    const maxDateStr = `${maxDateObj.getFullYear()}-${String(maxDateObj.getMonth() + 1).padStart(2, '0')}-${String(maxDateObj.getDate()).padStart(2, '0')}`;

    // Compute Sunday of target week
    const currentDayOfWeek = now.getDay(); // 0 is Sunday
    const startOfWeek = new Date(now.getFullYear(), now.getMonth(), now.getDate() - currentDayOfWeek + (offset * 7));

    const daysData = [];
    let startMonth = startOfWeek.getMonth();
    let endMonth = startOfWeek.getMonth();
    let startYear = startOfWeek.getFullYear();

    for (let i = 0; i < 7; i++) {
      const d = new Date(startOfWeek.getFullYear(), startOfWeek.getMonth(), startOfWeek.getDate() + i);
      const iso = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
      const isPast = iso < todayStr;
      const isWithinLeadGap = iso > todayStr && iso < minHourlyStr;
      const isTooFar = iso > maxDateStr;
      const isDisabled = isPast || isWithinLeadGap || isTooFar;
      const isToday = iso === todayStr;
      endMonth = d.getMonth();

      daysData.push({
        name: dayNamesShort[d.getDay()],
        date: String(d.getDate()).padStart(2, '0'),
        fullDate: iso,
        isPast: isPast,
        isWithinLeadGap: isWithinLeadGap,
        isTooFar: isTooFar,
        isDisabled: isDisabled,
        isToday: isToday
      });
    }

    // Month & year label
    let monthLabel = monthNames[startMonth] + ' ' + startYear;
    if (startMonth !== endMonth) {
      monthLabel = monthNames[startMonth] + ' - ' + monthNames[endMonth] + ' ' + startYear;
    }
    document.querySelectorAll('.week-month-label').forEach(el => {
      el.textContent = monthLabel;
    });

    // Disable prev week button if weekOffset <= 0, and next week button if maxDateStr is in/before current week
    const lastDayOfWeek = daysData[daysData.length - 1]?.fullDate || todayStr;
    document.querySelectorAll('.btn-prev-week').forEach(btn => {
      btn.disabled = (weekOffset <= 0);
    });
    document.querySelectorAll('.btn-next-week').forEach(btn => {
      btn.disabled = (lastDayOfWeek >= maxDateStr);
    });

    // Check if selectedFullDate is still in the visible week and enabled, otherwise pick first available
    const dateStillInView = daysData.find(d => d.fullDate === selectedFullDate && !d.isDisabled);
    if (!dateStillInView) {
      const firstAvailable = daysData.find(d => !d.isDisabled);
      if (firstAvailable) {
        selectedFullDate = firstAvailable.fullDate;
        selectedDate = firstAvailable.date;
        selectedDayName = firstAvailable.name;
        selectedIsToday = firstAvailable.isToday;
      }
    }

    // Render into containers
    const containers = [
      { id: 'desktop-days-container', isMobile: false },
      { id: 'mobile-days-container', isMobile: true }
    ];

    containers.forEach(({ id, isMobile }) => {
      const container = document.getElementById(id);
      if (!container) return;

      container.innerHTML = daysData.map(d => {
        const isActive = (d.fullDate === selectedFullDate);
        const disabledAttr = d.isDisabled ? 'disabled aria-disabled="true"' : '';
        const disabledClass = d.isDisabled ? 'disabled opacity-40 cursor-not-allowed pointer-events-none' : '';
        const activeClass = isActive && !d.isDisabled ? 'active' : '';
        const title = d.isPast
          ? 'Tanggal sudah terlewati'
          : (d.isWithinLeadGap
            ? 'Booking per jam minimal 3 hari sebelum kedatangan (H-3)'
            : (d.isTooFar ? 'Tanggal booking maksimal 14 hari ke depan' : (d.isToday ? 'Hari ini (Antrean Klinik)' : `${d.fullDate} (Booking Per Jam)`)));
        const sizeClass = isMobile ? 'text-[10px] py-1' : '';
        const smallSize = isMobile ? 'text-[8.5px]' : '';
        const boldSize = isMobile ? 'text-[13px]' : '';

        return `
          <button type="button"
            class="day-pill ${sizeClass} ${disabledClass} ${activeClass}"
            data-day="${d.name}"
            data-date="${d.date}"
            data-full-date="${d.fullDate}"
            data-is-past="${d.isPast ? '1' : '0'}"
            data-is-within-lead-gap="${d.isWithinLeadGap ? '1' : '0'}"
            data-is-too-far="${d.isTooFar ? '1' : '0'}"
            data-is-today="${d.isToday ? '1' : '0'}"
            ${disabledAttr}
            title="${title}">
            <small class="${smallSize}">${d.name}</small>
            <b class="${boldSize}">${d.date}</b>
          </button>
        `;
      }).join('');
    });

    // Re-attach listeners to day-pills
    document.querySelectorAll('.days-container .day-pill').forEach(btn => {
      btn.addEventListener('click', () => handleDayPillClick(btn));
    });

    // Update time slots
    updateTimeSlotsAvailability(selectedIsToday);
    syncBookedSlotsForDoctorAndDate();
  }

  // Initial event bindings for day and slot buttons
  document.querySelectorAll('.days-container .day-pill').forEach(btn => {
    btn.addEventListener('click', () => handleDayPillClick(btn));
  });

  document.querySelectorAll('.slots-container .slot-pill').forEach(btn => {
    btn.addEventListener('click', () => handleSlotPillClick(btn));
  });

  // Period Filter Chips (Semua, Pagi, Siang, Sore & Malam)
  let currentSlotPeriod = 'all';

  function filterTimeSlots(period) {
    currentSlotPeriod = period;

    document.querySelectorAll('.slot-filter-chip').forEach(chip => {
      const isMatch = (chip.dataset.period === period);
      chip.classList.toggle('active', isMatch);
      chip.classList.toggle('bg-[#012D68]', isMatch);
      chip.classList.toggle('text-white', isMatch);
      chip.classList.toggle('border-[#012D68]', isMatch);
      chip.classList.toggle('bg-white', !isMatch);
      chip.classList.toggle('text-slate-600', !isMatch);
      chip.classList.toggle('border-slate-200', !isMatch);
    });

    let firstVisibleValidSlot = null;
    let selectedStillVisible = false;

    document.querySelectorAll('.slot-pill').forEach(pill => {
      const matchPeriod = (period === 'all' || pill.dataset.period === period);
      if (matchPeriod) {
        pill.style.display = '';
        if (pill.dataset.isPast !== '1' && !firstVisibleValidSlot) {
          firstVisibleValidSlot = pill.dataset.time;
        }
        if (pill.dataset.time === selectedTime && pill.dataset.isPast !== '1') {
          selectedStillVisible = true;
        }
      } else {
        pill.style.display = 'none';
      }
    });

    if (!selectedStillVisible && firstVisibleValidSlot) {
      selectedTime = firstVisibleValidSlot;
      document.querySelectorAll('.slot-pill').forEach(pill => {
        pill.classList.toggle('active', pill.dataset.time === selectedTime && pill.dataset.isPast !== '1');
      });
      if (modalDocSchedule) {
        modalDocSchedule.textContent = `${selectedDayName} ${selectedDate} · ${selectedTime} WIB`;
      }
    }
  }

  document.querySelectorAll('.slot-filter-chip').forEach(chip => {
    chip.addEventListener('click', () => {
      filterTimeSlots(chip.dataset.period || 'all');
    });
  });

  // Week navigation button listeners
  document.querySelectorAll('.btn-prev-week').forEach(btn => {
    btn.addEventListener('click', () => {
      if (weekOffset > 0) {
        renderCalendarWeek(weekOffset - 1);
      }
    });
  });

  document.querySelectorAll('.btn-next-week').forEach(btn => {
    btn.addEventListener('click', () => {
      renderCalendarWeek(weekOffset + 1);
    });
  });

  // Run initial slot availability check
  updateTimeSlotsAvailability(selectedIsToday);

  // Booking Registration Modal Elements
  const bookingModalBackdrop = document.getElementById('booking-modal-backdrop');
  const bookingModal = document.getElementById('booking-modal');
  const btnCloseModal = document.getElementById('btn-close-modal');
  const btnCancelBooking = document.getElementById('btn-cancel-booking');
  const btnConfirmBooking = document.getElementById('btn-confirm-booking');
  const modalDocImg = document.getElementById('modal-doc-img');
  const modalDocInitials = document.getElementById('modal-doc-initials');
  const modalDocName = document.getElementById('modal-doc-name');
  const modalDocRating = document.getElementById('modal-doc-rating');
  const modalDocSpecialty = document.getElementById('modal-doc-specialty');
  const modalDocSchedule = document.getElementById('modal-doc-schedule');
  const modalDocPrice = document.getElementById('modal-doc-price');

  const regPatientName = document.getElementById('reg-patient-name');
  const regPatientPhone = document.getElementById('reg-patient-phone');
  const regSymptoms = document.getElementById('reg-symptoms');
  const symptomsError = document.getElementById('symptoms-error');
  const regDuration = document.getElementById('reg-duration');
  const regSeverity = document.getElementById('reg-severity');
  const regNotes = document.getElementById('reg-notes');
  const quickSymptomsChips = document.querySelectorAll('#quick-symptoms-chips .symptom-chip');
  const durationPills = document.querySelectorAll('#duration-selector .duration-pill');
  const severityPills = document.querySelectorAll('#severity-selector .severity-pill');

  // Open & Close Booking Intake Modal
  let lastBookingModalOpener = null;

  function openBookingModal() {
    lastBookingModalOpener = document.activeElement;
    if (!currentDoctor) {
      currentDoctor = {
        id: 3,
        name: 'Dr. Saran Mitchell',
        specialty: 'Orthopedist',
        image: 'images/doctors/doctor-3.png',
        initials: 'SM'
      };
    }

    if (regSymptoms && !regSymptoms.value.trim()) {
      const typedKeluhan = panelKeluhanInput?.value.trim()
        || mobilePanelKeluhanInput?.value.trim()
        || searchInput?.value.trim()
        || mobileSearchInput?.value.trim()
        || '';
      if (typedKeluhan) {
        regSymptoms.value = typedKeluhan;
      }
    }

    syncModalDoctorDisplay();
    autoAssignDoctorFromModalSymptoms();

    // Clear error
    if (symptomsError) symptomsError.classList.add('hidden');
    if (regSymptoms) regSymptoms.classList.remove('!border-rose-500');

    // Display modal
    if (bookingModalBackdrop) {
      bookingModalBackdrop.classList.remove('hidden');
      // slight delay for transition
      requestAnimationFrame(() => {
        bookingModalBackdrop.classList.add('open');
        if (regSymptoms) regSymptoms.focus();
      });
      document.body.style.overflow = 'hidden';
    }
  }

  function closeBookingModal() {
    if (bookingModalBackdrop) {
      bookingModalBackdrop.classList.remove('open');
      setTimeout(() => {
        bookingModalBackdrop.classList.add('hidden');
        document.body.style.overflow = '';
        if (lastBookingModalOpener && typeof lastBookingModalOpener.focus === 'function') {
          lastBookingModalOpener.focus();
        }
      }, 200);
    }
  }

  function syncModalDoctorDisplay() {
    if (!currentDoctor) return;
    if (modalDocImg) {
      if (currentDoctor.image) {
        modalDocImg.src = currentDoctor.image;
        modalDocImg.alt = currentDoctor.name;
        modalDocImg.style.display = 'block';
        if (modalDocInitials) modalDocInitials.style.display = 'none';
      } else {
        modalDocImg.style.display = 'none';
        if (modalDocInitials) {
          modalDocInitials.textContent = currentDoctor.initials;
          modalDocInitials.style.display = 'block';
        }
      }
    }
    if (modalDocName) modalDocName.textContent = currentDoctor.name;
    if (modalDocRating) modalDocRating.textContent = currentDoctor.rating;
    if (modalDocSpecialty) modalDocSpecialty.textContent = currentDoctor.specialty;
    if (modalDocSchedule) modalDocSchedule.textContent = `${selectedDayName} ${selectedDate} · ${selectedTime} WIB`;
    if (modalDocPrice) modalDocPrice.textContent = currentDoctor.price;
    renderDailyQueueBanner();
  }

  // Automatic Symptom-to-Doctor Assignment in Modal
  function autoAssignDoctorFromModalSymptoms() {
    if (!regSymptoms) return;
    const rule = matchSymptomToCategory(regSymptoms.value);
    if (!rule) return;

    const matchingCard = findDoctorCardByCategory(rule.category);
    if (matchingCard && String(matchingCard.dataset.id) !== String(currentDoctor?.id)) {
      selectDoctor(matchingCard);
      syncModalDoctorDisplay();
    }
  }

  if (regSymptoms) {
    regSymptoms.addEventListener('input', autoAssignDoctorFromModalSymptoms);
  }

  // Quick symptom chips handling (toggle/append to textarea)
  quickSymptomsChips.forEach(chip => {
    chip.addEventListener('click', () => {
      const sym = chip.dataset.symptom;
      if (!regSymptoms) return;

      let currentVal = regSymptoms.value.trim();
      if (!currentVal) {
        regSymptoms.value = sym;
        chip.classList.add('added');
      } else if (!currentVal.toLowerCase().includes(sym.toLowerCase())) {
        regSymptoms.value = `${currentVal}, ${sym}`;
        chip.classList.add('added');
      } else {
        // Remove if clicked again
        const regex = new RegExp(`(^|,\\s*)${sym}(,\\s*|$)`, 'i');
        regSymptoms.value = currentVal.replace(regex, '$1').replace(/(^,\s*|,\s*$)/, '').trim();
        chip.classList.remove('added');
      }

      // Clear error
      if (symptomsError) symptomsError.classList.add('hidden');
      if (regSymptoms) regSymptoms.classList.remove('!border-rose-500');
      autoAssignDoctorFromModalSymptoms();
    });
  });

  // Duration selection pills
  durationPills.forEach(pill => {
    pill.addEventListener('click', () => {
      durationPills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      if (regDuration) regDuration.value = pill.dataset.duration;
    });
  });

  // Severity selection pills
  severityPills.forEach(pill => {
    pill.addEventListener('click', () => {
      severityPills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      if (regSeverity) regSeverity.value = pill.dataset.severity;
    });
  });

  // Modal Close Events
  if (btnCloseModal) btnCloseModal.addEventListener('click', closeBookingModal);
  if (btnCancelBooking) btnCancelBooking.addEventListener('click', closeBookingModal);
  if (bookingModalBackdrop) {
    bookingModalBackdrop.addEventListener('click', (e) => {
      if (e.target === bookingModalBackdrop) {
        closeBookingModal();
      }
    });
  }

  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && bookingModalBackdrop && bookingModalBackdrop.classList.contains('open')) {
      closeBookingModal();
    }
  });

  // Form submission and validation
  if (btnConfirmBooking) {
    btnConfirmBooking.addEventListener('click', () => {
      if (currentDoctor?.id && currentDoctorLeaves[String(currentDoctor.id)]) {
        const leave = currentDoctorLeaves[String(currentDoctor.id)];
        const reason = leave?.reason ? ` (${leave.reason})` : '';
        showToast(`${currentDoctor.name || 'Dokter'} sedang izin praktik pada tanggal ini${reason}. Silakan pilih tanggal atau dokter lain.`, '⚠️');
        return;
      }

      const symptomsVal = regSymptoms ? regSymptoms.value.trim() : '';
      if (!symptomsVal) {
        if (symptomsError) symptomsError.classList.remove('hidden');
        if (regSymptoms) {
          regSymptoms.classList.add('!border-rose-500');
          regSymptoms.focus();
        }
        return;
      }

      const patientName = regPatientName ? regPatientName.value.trim() : 'Pasien';
      const patientPhone = regPatientPhone ? regPatientPhone.value.trim() : '0812-9988-7766';
      const durationVal = regDuration ? regDuration.value : '1 - 3 Hari';
      const severityVal = regSeverity ? regSeverity.value : 'Sedang';
      const notesVal = regNotes ? regNotes.value.trim() : '';

      // Visual feedback loading state
      const originalText = btnConfirmBooking.dataset.defaultHtml || btnConfirmBooking.innerHTML;
      btnConfirmBooking.dataset.submitting = '1';
      btnConfirmBooking.disabled = true;
      btnConfirmBooking.innerHTML = `
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Memproses...</span>
      `;

      // Persist booking to database via API
      const bookingUrl = window.clinicRoutes?.bookingStore || '/booking';
      fetch(bookingUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        },
        body: JSON.stringify({
          patient_name: patientName,
          phone: patientPhone,
          symptoms: symptomsVal,
          duration: durationVal,
          severity: severityVal,
          notes: notesVal,
          doctor_id: currentDoctor?.id,
          auto_match_doctor: true,
          booking_time: selectedIsToday ? 'Antrean Klinik' : selectedTime,
          booking_date: selectedFullDate
        })
      })
      .then(async (res) => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.success) {
          const firstValidationErr = data.errors ? Object.values(data.errors).flat()[0] : null;
          const errDetail = firstValidationErr
            || data.message
            || 'Gagal memproses pendaftaran. Silakan periksa kembali jadwal Anda.';
          showToast(errDetail, '⚠️');
          delete btnConfirmBooking.dataset.submitting;
          btnConfirmBooking.disabled = false;
          btnConfirmBooking.innerHTML = originalText;
          updateDoctorLeaveUI(currentDoctorLeaves);
          return;
        }

        // Update "Next Appointment" cards in UI to reflect newly registered appointment
        const nextApptDesktop = document.querySelector('.next-appt-card');
        if (nextApptDesktop && currentDoctor) {
          const docImg = nextApptDesktop.querySelector('img');
          const docName = nextApptDesktop.querySelector('b');
          const docSpecialty = nextApptDesktop.querySelectorAll('small')[1];
          const docDateTime = nextApptDesktop.querySelectorAll('small')[2];

          if (docImg && currentDoctor.image) docImg.src = currentDoctor.image;
          if (docName) docName.textContent = currentDoctor.name;
          if (docSpecialty) docSpecialty.textContent = currentDoctor.specialty;
          if (docDateTime) docDateTime.textContent = `${selectedDayName} ${selectedDate} · ${selectedTime} WIB`;
        }

        const nextApptMobile = document.querySelector('.stacked-card');
        if (nextApptMobile && currentDoctor) {
          const mDocImg = nextApptMobile.querySelector('img');
          const mDocName = nextApptMobile.querySelector('b');
          const mDocSpecialty = nextApptMobile.querySelectorAll('small')[0];
          const mDocDateTime = nextApptMobile.querySelectorAll('small')[1];

          if (mDocImg && currentDoctor.image) mDocImg.src = currentDoctor.image;
          if (mDocName) mDocName.textContent = currentDoctor.name;
          if (mDocSpecialty) mDocSpecialty.textContent = currentDoctor.specialty;
          if (mDocDateTime) mDocDateTime.textContent = `${selectedDayName} ${selectedDate} · ${selectedTime} WIB`;
        }

        // Automatically switch card to 'before' (NEXT APPOINTMENT Upcoming)
        setAppointmentMode('before', false);

        const dQueueBadge = document.getElementById('desktop-before-queue-badge');
        if (dQueueBadge && data.queue?.queue_number) {
          dQueueBadge.textContent = `Antrean ${data.queue.queue_number}`;
          dQueueBadge.classList.remove('hidden');
        }
        const mQueueBadge = document.getElementById('mobile-before-queue-badge');
        if (mQueueBadge && data.queue?.queue_number) {
          mQueueBadge.textContent = `Antrean ${data.queue.queue_number}`;
          mQueueBadge.classList.remove('hidden');
        }

        // Show Rich Success Toast with Queue Number
        const queueNum = data.queue?.queue_number ? ` (Antrean: ${data.queue.queue_number})` : '';
        showToast(`Pendaftaran Berhasil!${queueNum} Sesi dengan ${currentDoctor.name} dijadwalkan pada ${selectedDayName} ${selectedDate} · ${selectedTime} WIB.`);
        syncBookedSlotsForDoctorAndDate();

        // Reset button
        delete btnConfirmBooking.dataset.submitting;
        btnConfirmBooking.disabled = false;
        btnConfirmBooking.innerHTML = originalText;

        // Reset inputs
        if (regSymptoms) regSymptoms.value = '';
        if (regNotes) regNotes.value = '';
        quickSymptomsChips.forEach(c => c.classList.remove('added'));

        // Close modal and mobile sheet
        closeBookingModal();
        closeMobileSheet();
      })
      .catch(() => {
        showToast('Terjadi kesalahan koneksi saat memproses jadwal booking.', '⚠️');
        delete btnConfirmBooking.dataset.submitting;
        btnConfirmBooking.disabled = false;
        btnConfirmBooking.innerHTML = originalText;
        updateDoctorLeaveUI(currentDoctorLeaves);
      });
    });
  }

  // Booking Buttons Click -> Open Registration Modal
  const bookBtns = document.querySelectorAll('.btn-book-session');
  bookBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      openBookingModal();
    });
  });

  // Reschedule & Join Call Buttons
  const rescheduleBtns = document.querySelectorAll('.btn-reschedule');
  rescheduleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      showToast('Permintaan jadwal ulang (Reschedule) telah dikirimkan ke dokter.');
    });
  });

  const joinCallBtns = document.querySelectorAll('.btn-join-call');
  joinCallBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      showToast('Menghubungkan panggilan video konsultasi...');
    });
  });

  // Theme Toggle
  const themeToggle = document.getElementById('theme-toggle');
  const updateThemeIcon = (theme) => {
    if (!themeToggle) return;
    const iconUse = themeToggle.querySelector('use');
    if (iconUse) {
      iconUse.setAttribute('href', theme === 'dark' ? '#icon-sun' : '#icon-moon');
    }
  };

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
      const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', newTheme);
      localStorage.setItem('theme', newTheme);
      updateThemeIcon(newTheme);
      showToast(`Mode tampilan diubah ke ${newTheme === 'dark' ? 'Gelap' : 'Terang'}`);
    });
  }

  // Reset and ensure default theme is strictly LIGHT
  let currentThemeSetting = localStorage.getItem('theme');
  // If it was previously defaulted to dark, reset to light
  if (!currentThemeSetting || currentThemeSetting === 'dark') {
    currentThemeSetting = 'light';
    localStorage.setItem('theme', 'light');
  }
  document.documentElement.setAttribute('data-theme', currentThemeSetting);
  updateThemeIcon(currentThemeSetting);

  // Mobile search toggle
  const mobileSearchTrigger = document.getElementById('mobile-search-trigger');
  const mobileSearchBar = document.getElementById('mobile-search-bar');
  if (mobileSearchTrigger && mobileSearchBar) {
    mobileSearchTrigger.addEventListener('click', () => {
      mobileSearchBar.classList.toggle('hidden');
      if (!mobileSearchBar.classList.contains('hidden')) {
        mobileSearchInput?.focus();
      }
    });
  }

  // ==========================================================================
  // KLINIK MARISTELLA: AUTOMATIC APPOINTMENT STATUS & BILLING DRAWER / MODAL
  // ==========================================================================

  const desktopStateBefore = document.getElementById('desktop-state-before');
  const desktopStateAfter = document.getElementById('desktop-state-after');
  const mobileStateBefore = document.getElementById('mobile-state-before');
  const mobileStateAfter = document.getElementById('mobile-state-after');

  const initialModeAttr = document.querySelector('.next-appt-card')?.dataset?.appointmentMode;
  let currentAppointmentMode = initialModeAttr || 'welcome';
  let isBillPaid = (currentAppointmentMode === 'welcome');

  function setAppointmentMode(mode, showNotification = true) {
    currentAppointmentMode = mode;

    if (mode === 'welcome') {
      document.querySelectorAll('.next-appt-card, .stacked-card, #mobile-next-appt-label').forEach(el => el.classList.add('hidden'));
      desktopStateBefore?.classList.add('hidden');
      desktopStateAfter?.classList.add('hidden');
      mobileStateBefore?.classList.add('hidden');
      mobileStateAfter?.classList.add('hidden');

      if (showNotification) {
        showToast('Tagihan telah lunas. Terima kasih atas kunjungan Anda di Klinik Maristella!');
      }
    } else if (mode === 'before') {
      document.querySelectorAll('.next-appt-card, .stacked-card, #mobile-next-appt-label').forEach(el => el.classList.remove('hidden'));
      desktopStateBefore?.classList.remove('hidden');
      desktopStateAfter?.classList.add('hidden');
      mobileStateBefore?.classList.remove('hidden');
      mobileStateAfter?.classList.add('hidden');

      if (showNotification) {
        showToast('Janji Temu Aktif: Menunggu jadwal konsultasi dokter.');
      }
    } else { // 'after'
      document.querySelectorAll('.next-appt-card, .stacked-card, #mobile-next-appt-label').forEach(el => el.classList.remove('hidden'));
      desktopStateBefore?.classList.add('hidden');
      desktopStateAfter?.classList.remove('hidden');
      mobileStateBefore?.classList.add('hidden');
      mobileStateAfter?.classList.remove('hidden');

      if (showNotification) {
        showToast('Pemeriksaan Selesai! Tagihan pemeriksaan Anda kini tersedia.');
      }
    }
  }

  // Interactive Notification Dropdown Toggle & Read Status
  const desktopNotifBtn = document.getElementById('desktop-notif-btn');
  const desktopNotifDropdown = document.getElementById('desktop-notif-dropdown');
  const mobileNotifBtn = document.getElementById('mobile-notif-btn');
  const mobileNotifDropdown = document.getElementById('mobile-notif-dropdown');

  desktopNotifBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    desktopNotifDropdown?.classList.toggle('hidden');
  });

  mobileNotifBtn?.addEventListener('click', (e) => {
    e.stopPropagation();
    mobileNotifDropdown?.classList.toggle('hidden');
  });

  document.addEventListener('click', (e) => {
    if (!desktopNotifDropdown?.contains(e.target) && !desktopNotifBtn?.contains(e.target)) {
      desktopNotifDropdown?.classList.add('hidden');
    }
    if (!mobileNotifDropdown?.contains(e.target) && !mobileNotifBtn?.contains(e.target)) {
      mobileNotifDropdown?.classList.add('hidden');
    }
  });

  window.markAllNotificationsRead = function() {
    const desktopBadge = document.getElementById('desktop-notif-badge');
    const mobileBadge = document.getElementById('mobile-notif-badge');
    const desktopCounter = document.getElementById('desktop-notif-counter');
    desktopBadge?.classList.add('hidden');
    mobileBadge?.classList.add('hidden');
    if (desktopCounter) desktopCounter.textContent = '0 Baru';
    showToast('Semua notifikasi ditandai telah dibaca.');
  };

  // Expose for external or programmatic triggering
  window.setAppointmentMode = setAppointmentMode;
  window.openBookingModal = openBookingModal;

  // ==========================================================================
  // AUTOMATIC REAL-TIME EXAMINATION STATUS SYNC
  // ==========================================================================
  let appointmentPollTimer = null;

  async function syncAppointmentStatus(notifyOnExamination = true) {
    if (!window.clinicRoutes?.appointmentStatus) return;
    try {
      const statusUrl = window.clinicRoutes.appointmentStatus;
      const res = await fetch(statusUrl, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
      if (res.status === 401 || res.status === 419) {
        if (appointmentPollTimer) {
          clearInterval(appointmentPollTimer);
          appointmentPollTimer = null;
        }
        return;
      }
      if (!res.ok) return;
      const data = await res.json();
      if (data && data.mode) {
        if (data.mode === 'after') {
          window.currentBookingCode = data.booking_code || '#BILL00124';
          window.currentBookingId = data.booking_id;

          const desktopDoc = document.getElementById('desktop-after-doc-name') || document.querySelector('#desktop-state-after b');
          if (desktopDoc && data.doctor_name) desktopDoc.textContent = data.doctor_name;
          const mobileDoc = document.getElementById('mobile-after-doc-name') || document.querySelector('#mobile-state-after b');
          if (mobileDoc && data.doctor_name) mobileDoc.textContent = data.doctor_name;

          const desktopImg = document.getElementById('desktop-after-doc-img') || document.querySelector('#desktop-state-after img');
          if (desktopImg && data.image) desktopImg.src = data.image;
          const mobileImg = document.getElementById('mobile-after-doc-img') || document.querySelector('#mobile-state-after img');
          if (mobileImg && data.image) mobileImg.src = data.image;

          const desktopRef = document.getElementById('desktop-after-ref-code');
          if (desktopRef && data.booking_code) desktopRef.textContent = 'Ref: ' + data.booking_code;
          const mobileRef = document.getElementById('mobile-after-ref-code');
          if (mobileRef && data.booking_code) mobileRef.textContent = data.booking_code;

          if (data.total_amount) {
            const formattedTotal = 'Rp ' + Number(data.total_amount).toLocaleString('id-ID');
            const dTot = document.getElementById('desktop-total-display');
            if (dTot) dTot.textContent = formattedTotal;
            const mTot = document.getElementById('mobile-total-display');
            if (mTot) mTot.textContent = formattedTotal;
            const dPay = document.getElementById('desktop-pay-btn-label');
            if (dPay) dPay.textContent = `Bayar Sekarang (${formattedTotal})`;
            const mPay = document.getElementById('mobile-pay-btn-label');
            if (mPay) mPay.textContent = `Bayar (${formattedTotal})`;
          }
          if (data.bill) {
            applyBill(data.bill);
          }
        } else if (data.mode === 'before') {
          window.currentBookingCode = data.booking_code;
          window.currentBookingId = data.booking_id;

          const desktopBeforeDoc = document.querySelector('#desktop-state-before b');
          if (desktopBeforeDoc && data.doctor_name) desktopBeforeDoc.textContent = data.doctor_name;
          const desktopBeforeImg = document.querySelector('#desktop-state-before img');
          if (desktopBeforeImg && data.image) desktopBeforeImg.src = data.image;

          const mobileBeforeDoc = document.querySelector('#mobile-state-before b');
          if (mobileBeforeDoc && data.doctor_name) mobileBeforeDoc.textContent = data.doctor_name;
          const mobileBeforeImg = document.querySelector('#mobile-state-before img');
          if (mobileBeforeImg && data.image) mobileBeforeImg.src = data.image;

          const dQueueBadge = document.getElementById('desktop-before-queue-badge');
          if (dQueueBadge && data.queue_number) {
            dQueueBadge.textContent = `Antrean ${data.queue_number}`;
            dQueueBadge.classList.remove('hidden');
          }
          const mQueueBadge = document.getElementById('mobile-before-queue-badge');
          if (mQueueBadge && data.queue_number) {
            mQueueBadge.textContent = `Antrean ${data.queue_number}`;
            mQueueBadge.classList.remove('hidden');
          }
        }

        if (data.mode !== currentAppointmentMode) {
          setAppointmentMode(data.mode, false);
          if (data.mode === 'after' && notifyOnExamination) {
            showToast('Pemeriksaan Selesai! Dokter telah menyelesaikan sesi konsultasi Anda. Tagihan siap dibayar.');
          }
        }
      }
    } catch (_) {
      // Ignore background sync errors
    }
  }

  // Poll periodically every 4 seconds only on authenticated patient views
  if (window.clinicRoutes?.appointmentStatus) {
    appointmentPollTimer = setInterval(() => syncAppointmentStatus(true), 4000);
    window.addEventListener('focus', () => syncAppointmentStatus(true));
  }

  // Listen for instant cross-tab notification when doctor submits SOAP
  window.addEventListener('storage', (event) => {
    if (event.key === 'klinik_doctor_examination_completed') {
      syncAppointmentStatus(true);
    }
  });

  // Drawer and Modal Elements
  const billOverlay = document.getElementById('overlay');
  const billDrawer = document.getElementById('drawer');
  const cashModal = document.getElementById('modal');
  const paymentSuccessModal = document.getElementById('payment-success-modal');
  const closeDrawerBtn = document.getElementById('closeDrawer');
  const closeModalBtn = document.getElementById('closeModal');
  const successCloseBtn = document.getElementById('successCloseBtn');
  const successBackBtn = document.getElementById('successBackBtn');
  const successPrintBtn = document.getElementById('successPrintBtn');
  const successAmount = document.getElementById('success-amount');
  const successAmountPaid = document.getElementById('success-amount-paid');
  const successItemTreatmentTitle = document.getElementById('success-item-treatment-title');
  const successItemTreatmentAmount = document.getElementById('success-item-treatment-amount');
  const successItemMedTitle = document.getElementById('success-item-medicine-title');
  const successItemMedAmount = document.getElementById('success-item-medicine-amount');
  const successBodyTreatment = document.getElementById('success-body-treatment');
  const successBodyMedicine = document.getElementById('success-body-medicine');
  const openCashBtn = document.getElementById('openCash');
  const payBtn = document.getElementById('payBtn');
  const noteInput = document.getElementById('note');
  const noteCounter = document.getElementById('cnt');
  const amountInput = document.getElementById('amount');
  const chipButtons = document.querySelectorAll('.chip');
  const btnToggleBreakdown = document.getElementById('btn-toggle-item-breakdown');
  const itemsBreakdownPanel = document.getElementById('items-breakdown-panel');
  const viewDetailsText = document.getElementById('view-details-text');
  const btnShowMoreMethods = document.getElementById('btn-show-more-methods');
  const morePaymentMethods = document.getElementById('more-payment-methods');
  const showMoreText = document.getElementById('show-more-text');
  const showMoreIcon = document.getElementById('show-more-icon');

  function openBillDrawer() {
    billDrawer?.classList.add('show');
    billOverlay?.classList.add('show');
  }

  function closeBillDrawer() {
    billDrawer?.classList.remove('show');
    if (!cashModal?.classList.contains('show') && !paymentSuccessModal?.classList.contains('show')) {
      billOverlay?.classList.remove('show');
    }
  }

  function openCashModal() {
    cashModal?.classList.add('show');
    billOverlay?.classList.add('show');
  }

  function closeCashModal() {
    cashModal?.classList.remove('show');
    if (!billDrawer?.classList.contains('show') && !paymentSuccessModal?.classList.contains('show')) {
      billOverlay?.classList.remove('show');
    }
  }

  function openPaymentSuccessModal() {
    // Close any previous drawers/modals
    billDrawer?.classList.remove('show');
    cashModal?.classList.remove('show');

    // Receipt mirrors the real bill decided by the doctor (consultation + prescribed medicines)
    renderReceipt(currentBill);

    billOverlay?.classList.add('show');
    paymentSuccessModal?.classList.add('show');
  }

  function closePaymentSuccessModal() {
    paymentSuccessModal?.classList.remove('show');
    if (!billDrawer?.classList.contains('show') && !cashModal?.classList.contains('show')) {
      billOverlay?.classList.remove('show');
    }
  }

  window.openPaymentSuccessModal = openPaymentSuccessModal;
  window.closePaymentSuccessModal = closePaymentSuccessModal;

  function closeAllBillPopups() {
    billDrawer?.classList.remove('show');
    cashModal?.classList.remove('show');
    paymentSuccessModal?.classList.remove('show');
    billOverlay?.classList.remove('show');
  }

  // Trigger buttons on Next Appointment Card
  document.querySelectorAll('.btn-open-bill-drawer').forEach(btn => {
    btn.addEventListener('click', openBillDrawer);
  });

  document.querySelectorAll('.btn-trigger-payment').forEach(btn => {
    btn.addEventListener('click', () => {
      openBillDrawer();
      setTimeout(() => {
        openCashModal();
      }, 250);
    });
  });

  document.querySelectorAll('.btn-open-success-modal').forEach(btn => {
    btn.addEventListener('click', openPaymentSuccessModal);
  });

  document.querySelectorAll('.btn-print-receipt').forEach(btn => {
    btn.addEventListener('click', () => {
      openPaymentSuccessModal();
      setTimeout(() => {
        window.print();
      }, 350);
    });
  });

  closeDrawerBtn?.addEventListener('click', closeBillDrawer);
  closeModalBtn?.addEventListener('click', closeCashModal);
  successCloseBtn?.addEventListener('click', closePaymentSuccessModal);
  successBackBtn?.addEventListener('click', closePaymentSuccessModal);
  successPrintBtn?.addEventListener('click', () => window.print());

  // Accordion inside payment success modal
  document.querySelectorAll('.success-modal .acc-head').forEach(btn => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.acc-item');
      if (item) {
        const isOpen = item.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      }
    });
  });

  billOverlay?.addEventListener('click', () => {
    if (paymentSuccessModal?.classList.contains('show')) {
      closePaymentSuccessModal();
    } else if (cashModal?.classList.contains('show')) {
      closeCashModal();
    } else {
      closeAllBillPopups();
    }
  });

  openCashBtn?.addEventListener('click', openCashModal);

  // Keyboard accessibility
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (paymentSuccessModal?.classList.contains('show')) {
        closePaymentSuccessModal();
      } else if (cashModal?.classList.contains('show')) {
        closeCashModal();
      } else if (billDrawer?.classList.contains('show')) {
        closeBillDrawer();
      }
    }
  });

  // Note Character Counter
  if (noteInput && noteCounter) {
    noteInput.addEventListener('input', (e) => {
      noteCounter.textContent = `${e.target.value.length}/200`;
    });
  }

  // ==========================================================================
  // PATIENT BILL (Consultation fee + medicines prescribed by the doctor)
  // Data source: `bill` payload from the server (initial render & /appointment-status)
  // ==========================================================================

  const formatRupiah = (value) => 'Rp ' + Math.round(Number(value) || 0).toLocaleString('id-ID');

  function escapeHtml(value) {
    return String(value ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function readInitialBill() {
    try {
      const raw = document.getElementById('bill-data')?.textContent;
      return raw ? JSON.parse(raw) : null;
    } catch (_) {
      return null;
    }
  }

  let currentBill = readInitialBill() || {
    booking_id: null,
    booking_code: '',
    doctor_name: 'Dokter Pemeriksa',
    specialty: '',
    tariff_plan: 'consultation_only',
    consultation_fee: 0,
    medicine_cost: 0,
    total_amount: 0,
    medications: []
  };

  const setText = (id, text) => {
    const el = document.getElementById(id);
    if (el) el.textContent = text;
  };

  function medicineLineHtml(med) {
    const usage = [med.dose, med.frequency].filter(Boolean).join(' · ');
    return `
      <li class="flex justify-between gap-3">
        <div class="min-w-0">
          <b class="block font-semibold text-slate-800 dark:text-slate-100">${escapeHtml(med.name)}</b>
          <small class="block text-[10.5px] text-slate-500 dark:text-slate-400">${escapeHtml(med.quantity)} ${escapeHtml(med.satuan)} × ${formatRupiah(med.harga)}</small>
          ${usage ? `<small class="block text-[10.5px] text-slate-400">Aturan pakai: ${escapeHtml(usage)}</small>` : ''}
        </div>
        <b class="font-semibold whitespace-nowrap text-slate-700 dark:text-slate-200">${formatRupiah(med.subtotal)}</b>
      </li>`;
  }

  function renderReceipt(bill) {
    const meds = Array.isArray(bill.medications) ? bill.medications : [];
    const total = formatRupiah(bill.total_amount);

    if (successAmount) successAmount.textContent = total;
    if (successAmountPaid) successAmountPaid.textContent = total;

    if (successItemTreatmentTitle) successItemTreatmentTitle.textContent = 'Jasa Konsultasi (1)';
    if (successItemTreatmentAmount) successItemTreatmentAmount.textContent = formatRupiah(bill.consultation_fee);
    if (successBodyTreatment) {
      successBodyTreatment.innerHTML = `<div><span>Jasa Konsultasi ${escapeHtml(bill.doctor_name)}</span><span>${formatRupiah(bill.consultation_fee)}</span></div>`;
    }

    if (successItemMedTitle) successItemMedTitle.textContent = `Obat (${meds.length})`;
    if (successItemMedAmount) successItemMedAmount.textContent = formatRupiah(bill.medicine_cost);
    if (successBodyMedicine) {
      successBodyMedicine.innerHTML = meds.length
        ? meds.map((med) => `<div><span>${escapeHtml(med.name)} (${escapeHtml(med.quantity)} ${escapeHtml(med.satuan)} × ${formatRupiah(med.harga)})</span><span>${formatRupiah(med.subtotal)}</span></div>`).join('')
        : '<div><span class="italic text-slate-400">Pemeriksaan konsultasi saja tanpa resep obat</span><span>Rp 0</span></div>';
    }

    document.querySelectorAll('[data-bill-code]').forEach((el) => { el.textContent = bill.booking_code || '-'; });
    document.querySelectorAll('[data-bill-specialty]').forEach((el) => { el.textContent = bill.specialty || 'Poliklinik'; });
  }

  function applyBill(bill) {
    if (!bill) return;
    currentBill = bill;

    const meds = Array.isArray(bill.medications) ? bill.medications : [];
    const hasMedicine = meds.length > 0;
    const total = formatRupiah(bill.total_amount);
    const planLabel = hasMedicine ? 'Konsultasi + Resep Obat' : 'Hanya Konsultasi Dokter';
    const medNames = meds.map((med) => med.name).join(', ');

    if (bill.booking_id) window.currentBookingId = bill.booking_id;
    if (bill.booking_code) window.currentBookingCode = bill.booking_code;

    // 1. Bill cards (desktop & mobile)
    setText('desktop-total-display', total);
    setText('mobile-total-display', total);
    setText('desktop-pay-btn-label', `Bayar Sekarang (${total})`);
    setText('mobile-pay-btn-label', `Bayar (${total})`);
    setText('desktop-tariff-label', planLabel);
    setText('mobile-tariff-label', planLabel);

    ['desktop', 'mobile'].forEach((prefix) => {
      const summary = document.getElementById(`${prefix}-medicine-summary`);
      if (!summary) return;
      summary.classList.toggle('hidden', !hasMedicine);
      summary.title = medNames;
      summary.innerHTML = `Obat: <span class="font-semibold text-slate-700 dark:text-slate-200">${escapeHtml(medNames)}</span> · ${formatRupiah(bill.medicine_cost)}`;
    });

    // 2. Bill drawer
    setText('drawer-tariff-name', planLabel);
    setText('drawer-tariff-badge-price', total);
    setText('drawer-item-treatment-title', 'Jasa Konsultasi (1)');
    setText('drawer-item-treatment-desc', bill.doctor_name + (bill.specialty ? ` · ${bill.specialty}` : ''));
    setText('drawer-item-treatment-amount', formatRupiah(bill.consultation_fee));
    setText('drawer-item-medicine-title', `Obat (${meds.length})`);
    setText('drawer-item-medicine-desc', hasMedicine ? medNames : 'Tidak ada resep obat dari dokter');
    setText('drawer-item-medicine-amount', formatRupiah(bill.medicine_cost));
    setText('drawer-subtotal-display', total);
    setText('drawer-total-display', total);

    document.querySelectorAll('[data-bill-doctor]').forEach((el) => { el.textContent = bill.doctor_name; });
    document.querySelectorAll('[data-bill-consultation]').forEach((el) => { el.textContent = formatRupiah(bill.consultation_fee); });

    const medicineList = document.getElementById('drawer-medicine-list');
    if (medicineList) {
      medicineList.innerHTML = hasMedicine
        ? meds.map(medicineLineHtml).join('')
        : '<li class="italic text-slate-400">Dokter tidak meresepkan obat (hanya konsultasi).</li>';
    }

    // 3. Cash payment modal
    setText('modal-total-display', total);
    setText('modal-plan-name', hasMedicine ? 'Konsultasi + Resep Obat Klinik' : 'Hanya Konsultasi Dokter');
    setText('modal-plan-price', total);
    setText('modal-plan-desc', hasMedicine
      ? `Dokter meresepkan ${meds.length} obat: ${medNames}.`
      : 'Dokter menetapkan sesi konsultasi/edukasi tanpa resep obat farmasi klinik.');
    setText('modal-pay-button-label', `Bayar ${total}`);

    // 4. Receipt
    renderReceipt(bill);
  }

  window.applyBill = applyBill;
  applyBill(currentBill);

  // Toggle itemized breakdown inside the bill drawer
  btnToggleBreakdown?.addEventListener('click', () => {
    const isHidden = itemsBreakdownPanel?.classList.toggle('hidden');
    btnToggleBreakdown.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
    if (viewDetailsText) viewDetailsText.textContent = isHidden ? 'Lihat Rincian' : 'Sembunyikan Rincian';
  });

  // Show more payment methods
  btnShowMoreMethods?.addEventListener('click', () => {
    const isHidden = morePaymentMethods?.classList.toggle('hidden');
    if (showMoreText) showMoreText.textContent = isHidden ? 'Tampilkan Lainnya' : 'Sembunyikan';
    if (showMoreIcon) showMoreIcon.style.transform = isHidden ? '' : 'rotate(180deg)';
  });

  // Pay Confirmation Process (Saves to database and transforms card to Welcome state)
  payBtn?.addEventListener('click', () => {
    const bill = currentBill;
    const totalLabel = formatRupiah(bill.total_amount);
    const originalText = payBtn.innerHTML;
    payBtn.disabled = true;
    payBtn.innerHTML = `
      <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
      </svg>
      <span>Menyimpan Pembayaran...</span>
    `;

    const paymentUrl = window.clinicRoutes?.paymentProcess || '/payment';
    fetch(paymentUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      body: JSON.stringify({
        booking_id: bill.booking_id || window.currentBookingId || null,
        invoice_number: bill.booking_code || window.currentBookingCode || null,
        tariff_plan: bill.tariff_plan,
        amount: Number(bill.total_amount) || null,
        payment_method: 'cash',
        notes: noteInput && noteInput.value ? noteInput.value : 'Pembayaran tagihan via portal pasien'
      })
    })
      .then(res => {
        if (!res.ok) throw new Error('Payment failed');
        return res.json();
      })
      .then(() => {
        isBillPaid = true;
        payBtn.disabled = false;
        payBtn.innerHTML = originalText;

        closeAllBillPopups();

        // Transforms card to 'welcome' (removes Tagihan card)
        setAppointmentMode('welcome', false);

        showToast(`Pembayaran ${totalLabel} berhasil dicatat di database!`);

        // Automatically display the Payment Success Receipt Modal
        setTimeout(() => {
          openPaymentSuccessModal();
        }, 300);

        try {
          localStorage.setItem('klinik_payment_completed', Date.now().toString());
        } catch (e) {}
      })
      .catch(() => {
        payBtn.disabled = false;
        payBtn.innerHTML = originalText;
        showToast('Pembayaran gagal disimpan. Silakan coba lagi.');
      });
  });

  window.printInvoiceReceipt = function() {
    openPaymentSuccessModal();
    showToast(`Mencetak kuitansi resmi Klinik Maristella ${currentBill.booking_code || ''}...`);
    setTimeout(() => {
      window.print();
    }, 400);
  };
});
