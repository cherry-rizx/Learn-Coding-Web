// Alur kuis. Browser hanya menampilkan soal & mengirim jawaban; penilaian di server.
(function () {
  'use strict';

  const { api, el, icon, richText, renderHearts } = window.App;
  const boot = JSON.parse(document.getElementById('quiz-boot').textContent);

  const root = document.getElementById('quiz');
  const stage = root.querySelector('[data-stage]');
  const crumbs = root.querySelector('[data-crumbs]');
  const progressBox = document.querySelector('[data-progress-box]');
  const progressBar = document.querySelector('[data-progress]');
  const progressText = document.querySelector('[data-progress-text]');
  const progressLabel = document.querySelector('[data-progress-label]');
  const heartsBox = document.querySelector('[data-hearts-live]');
  const heartsCount = document.querySelector('[data-hearts-count]');
  const footer = document.querySelector('[data-footer]');
  const counter = footer.querySelector('[data-counter]');
  const checkBtn = footer.querySelector('[data-check]');

  const fb = document.querySelector('[data-feedback]');
  const fbBadge = fb.querySelector('[data-fb-badge]');
  const fbTitle = fb.querySelector('[data-fb-title]');
  const fbChip = fb.querySelector('[data-fb-chip]');
  const fbBody = fb.querySelector('[data-fb-body]');
  const fbNext = fb.querySelector('[data-fb-next]');

  let state = null;
  let hearts = null;
  let picked = null; // mcq: id opsi, arrange: daftar id
  let busy = false;
  let onFeedbackNext = null;
  let gameover = null;

  async function load() {
    const res = await api(boot.stateUrl, null, 'GET');
    if (!res.ok || !res.data) return fatal();
    if (res.data.restart) return (window.location.href = boot.levelUrl);
    render(res.data);
  }

  function fatal(msg) {
    stage.replaceChildren(el('div', { class: 'alert alert-error' }, icon('alert'), el('div', { text: msg || 'Gagal memuat soal. Coba muat ulang halaman.' })));
  }

  function setHearts(h) {
    hearts = h;
    renderHearts(heartsBox, h);
    heartsCount.textContent = String(h.hearts);
  }

  function setProgress(done, total) {
    const pct = Math.round((done / total) * 100);
    progressBar.style.width = pct + '%';
    progressText.textContent = pct + '% Selesai';
  }

  function render(s) {
    state = s;
    picked = s.question.type === 'arrange' ? [] : null;
    closeFeedback();

    setProgress(s.index, s.total);
    setHearts(s.hearts);
    counter.replaceChildren('Soal ', el('b', { text: String(s.index + 1) }), ` dari ${s.total}` + (s.is_replay ? ' · mode ulang (tanpa potong hearts)' : ''));

    if (s.blocked) return renderBlocked(s.hearts);

    footer.classList.remove('hidden');
    const q = s.question;
    const nodes = [
      el('div', { class: 'q-type', text: q.type === 'arrange' ? 'Susun potongan berikut' : 'Pilih jawaban yang benar' }),
      el('div', { class: 'q-prompt' }, richText(q.prompt)),
      q.type === 'arrange' ? renderArrange(q) : renderMcq(q),
    ];

    if (s.phase === 'retry' && s.clue) {
      nodes.push(kodiTip('Clue dari Kodi', 'is-warn', el('p', {}, richText(s.clue))));
    }
    if (s.phase === 'reveal' && s.reveal) {
      nodes.push(kodiTip('Jawaban yang benar', 'is-danger',
        el('div', { class: 'reveal-box', text: s.reveal.text }),
        s.explanation ? el('p', { style: 'margin-top:8px' }, richText(s.explanation)) : null,
        el('p', { style: 'margin-top:6px', text: 'Masukkan jawaban benar di atas untuk lanjut (tidak ada penalti).' }),
      ));
    }

    stage.replaceChildren(...nodes);

    const label = s.phase === 'first' ? 'Periksa' : s.phase === 'retry' ? 'Coba Lagi' : 'Kirim Jawaban Benar';
    checkBtn.replaceChildren(label + ' ', icon('arrow-right'));
    updateCheck();
  }

  function kodiTip(label, cls, ...children) {
    return el('div', { class: 'kodi-tip ' + (cls || '') },
      el('span', { class: 'kodi-tip-avatar' }, el('img', { src: boot.kodiUrl, alt: '' })),
      el('div', {}, el('strong', { class: 'kodi-tip-label', text: label }), ...children));
  }

  function renderMcq(q) {
    const box = el('div', { class: 'options', role: 'radiogroup' });
    const keys = 'ABCDEFGH';
    q.options.forEach((opt, i) => {
      const btn = el('button', {
        class: 'option' + (looksLikeCode(opt.content) ? ' option-code' : ''),
        type: 'button',
        role: 'radio',
        'aria-checked': 'false',
        'data-id': opt.id,
      },
      el('span', { class: 'key', text: keys[i] || String(i + 1) }),
      el('span', { class: 'option-text' }, el('span', { text: opt.content })),
      el('span', { class: 'option-mark' }, icon('check')));
      btn.addEventListener('click', () => {
        if (busy) return;
        picked = opt.id;
        box.querySelectorAll('.option').forEach((b) => {
          const on = Number(b.dataset.id) === opt.id;
          b.classList.toggle('is-selected', on);
          b.setAttribute('aria-checked', on ? 'true' : 'false');
        });
        updateCheck();
      });
      box.appendChild(btn);
    });
    return box;
  }

  function renderArrange(q) {
    const answer = el('div', { class: 'arrange-answer', 'aria-label': 'Jawabanmu' });
    const bank = el('div', { class: 'arrange-bank', 'aria-label': 'Potongan tersedia' });

    q.options.forEach((opt) => {
      const token = el('button', { class: 'token', type: 'button', text: opt.content });
      token.addEventListener('click', () => {
        if (busy || token.classList.contains('is-used')) return;
        token.classList.add('is-used');
        picked.push(opt.id);
        const chip = el('button', { class: 'token', type: 'button', text: opt.content, title: 'Ketuk untuk melepas' });
        chip.addEventListener('click', () => {
          if (busy) return;
          const idx = [...answer.children].indexOf(chip);
          picked.splice(idx, 1);
          chip.remove();
          token.classList.remove('is-used');
          updateCheck();
        });
        answer.appendChild(chip);
        updateCheck();
      });
      bank.appendChild(token);
    });

    return el('div', {}, answer, bank);
  }

  function looksLikeCode(text) {
    return /[<>{};=()$]/.test(text);
  }

  function updateCheck() {
    checkBtn.disabled = busy || picked === null || (Array.isArray(picked) && picked.length === 0);
  }

  async function check() {
    if (checkBtn.disabled) return;
    busy = true;
    updateCheck();
    const res = await api(boot.answerUrl, { answer: picked });
    busy = false;

    if (res.status === 409 && res.data?.error === 'no_hearts') return renderBlocked(res.data.hearts);
    if (res.status === 409 && res.data?.error === 'restart') return (window.location.href = boot.levelUrl);
    if (!res.ok || !res.data) {
      updateCheck();
      return openFeedback({ kind: 'bad', title: 'Koneksi bermasalah', body: 'Jawaban belum terkirim. Coba lagi.', button: 'Tutup', next: closeFeedback });
    }

    const r = res.data;
    const advance = () => (r.finished ? showResult(r.finished) : render(r.state));
    const nextLabel = r.finished ? 'Lihat Hasil Kuis' : 'Lanjut ke Soal Berikutnya';

    switch (r.result) {
      case 'correct':
        markOptions(picked, 'is-correct');
        openFeedback({ kind: 'good', title: pick(['Luar Biasa, Jawabanmu Tepat!', 'Mantap, Jawabanmu Benar!', 'Tepat Sekali!']), chip: [icon('star'), ' Benar di percobaan pertama'], body: r.explanation, button: nextLabel, next: advance });
        break;
      case 'correct_retry':
        markOptions(picked, 'is-correct');
        openFeedback({ kind: 'good', title: 'Benar, Setelah Clue!', chip: 'Belajar dari clue', body: r.explanation, button: nextLabel, next: advance });
        break;
      case 'copied':
        openFeedback({ kind: 'good', title: 'Sip, Sudah Benar.', body: 'Ingat-ingat jawaban ini ya.', button: nextLabel, next: advance });
        break;
      case 'wrong': {
        markOptions(picked, 'is-wrong', 'Pilihanmu (salah)');
        setHearts(r.hearts);
        state.hearts = r.hearts;
        openFeedback({
          kind: 'hint',
          title: 'Ups, Kurang Tepat!',
          chip: r.hearts_lost > 0 ? [icon('heart'), ` -${r.hearts_lost} Heart`] : null,
          body: 'Baca clue dari Kodi, lalu coba sekali lagi.',
          button: 'Lihat Clue & Coba Lagi',
          next: () => render(Object.assign({}, state, { phase: 'retry', clue: r.clue })),
        });
        break;
      }
      case 'reveal':
        markOptions(picked, 'is-wrong', 'Pilihanmu (salah)');
        markOptions(r.reveal.ids, 'is-correct', '✓ Jawaban yang benar');
        openFeedback({
          kind: 'bad',
          title: 'Masih Belum Tepat',
          reveal: r.reveal.text,
          body: r.explanation,
          button: 'Masukkan Jawaban Benar',
          next: () => render(Object.assign({}, state, { phase: 'reveal', reveal: r.reveal, explanation: r.explanation })),
        });
        break;
      case 'must_match':
        openFeedback({ kind: 'bad', title: 'Belum Sama', body: 'Masukkan jawaban persis seperti jawaban benar yang ditampilkan.', button: 'Ulangi', next: () => render(state) });
        break;
      default:
        fatal();
    }
  }

  function markOptions(ids, cls, note) {
    if (state.question.type !== 'mcq') return;
    const list = Array.isArray(ids) ? ids : [ids];
    stage.querySelectorAll('.option').forEach((b) => {
      b.disabled = true;
      if (!list.includes(Number(b.dataset.id))) return;
      b.classList.remove('is-selected');
      b.classList.add(cls);
      b.querySelector('.option-mark').replaceChildren(icon(cls === 'is-wrong' ? 'x' : 'check'));
      if (note) b.querySelector('.option-text').appendChild(el('span', { class: 'option-note', text: note }));
    });
  }

  function openFeedback({ kind, title, chip, body, reveal, button, next }) {
    fb.className = 'feedback is-open is-' + kind;
    fbBadge.replaceChildren(icon(kind === 'good' ? 'check' : kind === 'hint' ? 'heart' : 'x'));
    fbTitle.textContent = title;
    fbChip.replaceChildren();
    fbChip.className = chip ? 'fb-chip' : '';
    if (chip) fbChip.append(...[].concat(chip));
    const parts = [];
    if (reveal) parts.push(el('p', { text: 'Jawaban yang benar:' }), el('div', { class: 'reveal-box', text: reveal }));
    if (body) parts.push(el('p', {}, richText(body)));
    fbBody.replaceChildren(...parts);
    fbNext.replaceChildren(button + ' ', icon('arrow-right'));
    onFeedbackNext = next;
    footer.classList.add('hidden');
    fbNext.focus();
  }

  function closeFeedback() {
    fb.className = 'feedback';
    footer.classList.remove('hidden');
    onFeedbackNext = null;
  }

  // Modal "Nyawa Kamu Habis" di atas soal
  function renderBlocked(h) {
    closeFeedback();
    footer.classList.add('hidden');
    setHearts(h);
    gameover?.remove();
    const timer = el('span', { class: 'refill-timer', 'data-countdown': String(h.next_in) });
    timer.addEventListener('countdown:end', () => {
      gameover?.remove();
      gameover = null;
      load();
    });
    gameover = el('div', { class: 'modal', role: 'dialog', 'aria-modal': 'true', 'aria-labelledby': 'gameover-title' },
      el('div', { class: 'modal-card gameover-card' },
        el('a', { class: 'modal-close', href: boot.mapUrl, 'aria-label': 'Kembali ke peta' }, icon('x')),
        el('div', { class: 'gameover-kodi' }, el('img', { src: boot.kodiUrl, alt: '' }), el('b', {}, icon('heart'))),
        el('span', { class: 'pill pill-danger' }, el('span', { class: 'dot' }), ' 0 NYAWA TERSISA'),
        el('h2', { id: 'gameover-title', text: 'Nyawa Kamu Habis!' }),
        el('p', { text: 'Jangan patah semangat! Setiap kesalahan adalah bagian dari proses belajar koding. Progres kuismu tersimpan, dan hati akan terisi kembali secara otomatis.' }),
        el('div', { class: 'refill-box' },
          el('span', { class: 'icon-tile is-danger' }, icon('clock')),
          el('div', {}, el('small', { text: 'Pemulihan Otomatis' }), el('strong', { text: '+1 Nyawa berikutnya dalam' })),
          timer),
        el('a', { class: 'btn btn-primary btn-lg btn-block', href: boot.libraryUrl }, icon('book'), ' Baca Ulang Materi Level Ini'),
        el('a', { class: 'gameover-link', href: boot.mapUrl, text: 'Kembali ke Peta Belajar' }),
      ));
    document.body.appendChild(gameover);
    window.App.countdowns(gameover);
  }

  function showResult(f) {
    closeFeedback();
    footer.classList.add('hidden');
    crumbs.classList.add('hidden');
    root.classList.remove('quiz-shell');

    const pct = Math.round((f.correct / f.total) * 100);
    const wrong = f.total - f.correct;
    progressBar.style.width = (f.passed ? 100 : pct) + '%';
    progressBox.classList.toggle('is-bad', !f.passed);
    progressLabel.textContent = f.passed ? 'Progres Level' : 'Progres Kuis';
    progressText.textContent = f.passed ? `Level ${boot.levelNo} Selesai! (100%)` : `Kuis Belum Berhasil (${pct}%)`;

    const stars = el('div', { class: 'stars' });
    for (let i = 1; i <= 3; i++) stars.appendChild(icon(i <= f.stars ? 'star' : 'star-outline', i <= f.stars ? 'is-on' : 'is-off'));

    const h = hearts || { hearts: 0, max: 5 };
    const stat = (cls, ico, value, label) => el('div', { class: 'result-stat ' + cls },
      el('span', { class: 'icon-tile ' + cls }, icon(ico)), el('strong', { text: value }), el('span', { text: label }));

    const page = el('div', { class: 'result-page' },
      f.passed
        ? el('span', { class: 'pill pill-ok' }, icon('trophy'), ` Level ${boot.levelNo} selesai ${f.stars === 3 ? 'dengan gemilang' : 'dengan baik'}`)
        : el('span', { class: 'pill pill-warn' }, icon('bulb'), ' Perlu latihan lagi · minimal 70% untuk lulus'),
      el('h1', { text: f.passed ? `${boot.levelTitle} Berhasil Ditaklukkan!` : 'Jangan Menyerah, Belajar Butuh Proses!' }),
      el('p', { class: 'result-lead', text: f.passed
        ? 'Luar biasa! Bintang terbaikmu di level ini sudah disimpan. Lanjutkan misimu ke level berikutnya.'
        : 'Kamu belum mencapai syarat minimal untuk membuka level berikutnya. Yuk baca lagi materinya lalu taklukkan kuis ini!' }),
      el('div', { class: 'card result-card' },
        el('div', { class: 'result-kodi' + (f.passed ? '' : ' is-bad') }, el('img', { src: boot.kodiUrl, alt: '' })),
        stars,
        el('h2', { text: `${f.stars} dari 3 Bintang Diraih!` }),
        el('p', { class: 'result-note ' + (f.passed ? 'is-ok' : 'is-bad') }, icon(f.passed ? 'check' : 'x'), f.passed
          ? (f.stars === 3 ? ` Sempurna! Kamu menjawab ${f.correct} dari ${f.total} soal dengan tepat.` : ` Lulus! Kamu menjawab ${f.correct} dari ${f.total} soal dengan tepat.`)
          : ` Belum lulus: skor kamu ${pct}% (${f.correct} benar · ${wrong} salah). Butuh minimal 7 benar.`),
        el('div', { class: 'result-stats' },
          stat('is-warn', 'bolt', `${f.correct}/${f.total}`, 'Benar Pertama'),
          stat(f.passed ? 'is-ok' : 'is-danger', 'target', `${pct}%`, `${f.correct} Benar · ${wrong} Salah`),
          stat('is-danger', 'heart', `${h.hearts} / ${h.max}`, 'Sisa Nyawa')),
      ),
      f.passed && f.next
        ? el('div', { class: 'result-next is-ok' },
          el('span', { class: 'icon-tile' }, icon('play')),
          el('div', {}, el('small', {}, el('b', { text: 'Level Baru Terbuka' }), 'Kartu materi baru menunggu'),
            el('strong', { text: `Level ${boot.levelNo + 1} Sekarang Sudah Terbuka!` })))
        : null,
      !f.passed
        ? el('div', { class: 'result-next is-warn' },
          el('span', { class: 'icon-tile' }, icon('lock')),
          el('div', {}, el('small', {}, el('b', { text: `Level ${boot.levelNo + 1} Masih Terkunci` }), 'Rekomendasi belajar'),
            el('strong', { text: `Pelajari ulang materi '${boot.levelTitle}' lalu coba lagi!` })))
        : null,
      kodiTip(f.passed ? 'Pujian dari Kodi' : 'Tips & Semangat dari Kodi', '',
        el('p', { text: f.passed
          ? `"Kerja luar biasa! Kamu makin paham materi ${boot.chapterName}. Siap lanjut ke misi berikutnya?"`
          : '"Jangan berkecil hati! Koding memang butuh pembiasaan. Cek ringkasan materi sebentar, lalu kita coba taklukkan lagi kuis ini bersama!"' })),
    );
    stage.replaceChildren(page);

    const actions = el('div', { class: 'action-footer' }, el('div', { class: 'action-footer-inner' },
      f.passed
        ? el('a', { class: 'btn', href: f.retry }, icon('refresh'), ' Ulangi Kuis')
        : el('a', { class: 'btn', href: boot.libraryUrl }, icon('book'), ' Baca Ringkasan Materi'),
      el('div', { class: 'group' },
        el('a', { class: 'btn btn-muted btn-lg', href: boot.mapUrl, text: 'Lihat Peta Belajar' }),
        f.passed && f.next
          ? el('a', { class: 'btn btn-gradient btn-lg', href: f.next }, 'Lanjut ke Level Berikutnya ', icon('arrow-right'))
          : f.passed ? null : el('a', { class: 'btn btn-gradient btn-lg', href: f.retry }, icon('refresh'), ' Ulangi Kuis Sekarang ', icon('arrow-right'))),
    ));
    document.body.appendChild(actions);
    window.scrollTo({ top: 0 });
  }

  function pick(list) {
    return list[Math.floor(Math.random() * list.length)];
  }

  checkBtn.addEventListener('click', check);
  fbNext.addEventListener('click', () => onFeedbackNext && onFeedbackNext());

  // Keyboard: 1-8 pilih opsi, Enter periksa / lanjut
  document.addEventListener('keydown', (e) => {
    if (e.target.matches('input, textarea')) return;
    if (e.key === 'Enter') {
      if (fb.classList.contains('is-open')) {
        if (document.activeElement !== fbNext) { e.preventDefault(); fbNext.click(); }
      } else if (!checkBtn.disabled && document.activeElement?.tagName !== 'BUTTON') {
        e.preventDefault();
        check();
      }
    }
    if (/^[1-8]$/.test(e.key) && !fb.classList.contains('is-open')) {
      stage.querySelectorAll('.option')[Number(e.key) - 1]?.click();
    }
  });

  load();
})();
