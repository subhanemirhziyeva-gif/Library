let allBooks = [];
let currentUser = null;
let currentSection = 'home';
let currentGenre = 'ALL';
let searchTerm = '';
let shelfFilter = 'all';
let currentLang = localStorage.getItem('pine_lang') || 'az';
let activeClubId = null;

const i18n = {
    az: {
        sys_heading: 'Library management system',
        form_heading: 'Librarian Login Form',
        btn_login_red: 'Login',
        lost_pass: 'Lost your password?',
        btn_fill_admin: 'Admin Doldur',
        btn_new_acc: 'Qeydiyyat',
        btn_guest_browse: '📖 Qonaq kimi bax',
        reset_title: 'Şifrəni Bərpa Et',
        lbl_user_or_email: 'İstifadəçi adı və ya E-poçt *',
        lbl_new_pass: 'Yeni Şifrə (min. 6 simvol) *',
        btn_reset_save: 'Şifrəni Yenilə',
        top_msg1: '📖 Hər kitab yeni bir dünya açır.',
        top_msg2: '☆ Ruhunuza toxunan hekayələr, sakit oxu mühiti',
        nav_home: 'ANA SƏHİFƏ',
        nav_explore: 'KİTABLAR',
        nav_favorites: 'FAVORİTLƏR',
        nav_library: 'MƏNİM KİTABXANAM',
        nav_clubs: 'BİRGƏ OXU & KLUBLAR',
        nav_random: 'TƏSADÜFİ KİTAB',
        btn_add_book: '+ Kitab Əlavə Et',
        hero_eyebrow: 'KƏŞF ET. OXU. BÖYÜ.',
        hero_title: 'Hər kitab yeni bir dünya açır.',
        hero_sub: 'Növbəti sevimli hekayən cəmi bir səhifə uzaqlıqdadır.',
        hero_btn1: 'KİTABLARI KƏŞF ET →',
        hero_btn2: '🎲 TƏSADÜFİ KİTAB',
        hero_proof: '10,000+ oxucu tərəfindən sevilir',
        seal_top: 'Yeni<br>Kitablar',
        seal_sub: 'Bu Həftə!',
        feat1_t: 'ŞƏXSİ KİTABXANA',
        feat1_d: 'Oxuduqların və siyahıların',
        feat2_d: 'Oxu zamanı canlı piano',
        feat3_t: 'OXUMA TAYMERİ',
        feat3_d: '25 dəqiqəlik fokus rejimi',
        feat4_t: 'AYLIQ HƏDƏF',
        feat4_d: 'Oxu marafonunu izlə',
        shelf_hint: 'Kitabın üzərinə gəlin və ya klikləyin',
        cat_eye: 'JANRLARA GÖRƏ AXTAR',
        cat_title: 'Növbəti Kitabını Tap',
        cat_all: 'BÜTÜN JANRLAR →',
        books_eye: 'SEÇİLMİŞ ƏSƏRLƏR',
        books_all: 'BÜTÜN KİTABLAR →',
        search_ph: '🔍 Kitabın adına, müəllifinə və ya janrına görə axtar...',
        btn_reset: 'Sıfırla',
        shelf_all: 'Hamısı',
        shelf_reading: '📖 Oxuyuram',
        shelf_read: '✅ Oxudum',
        shelf_want: '🔖 Oxumaq İstədiklərim',
        goal_eye: '🎯 OXUMA MARAFONU',
        goal_title: 'Aylıq Kitab Oxuma Hədəfini Təyin Et',
        goal_desc: 'Özünə aylıq kitab hədəfi qoy və oxuduğun əsərləri işarələyərək irəliləyişini izlə.',
        goal_btn: 'HƏDƏFİ SAXLA',
        footer_desc: 'Hər kitab yeni bir dünya açır. Kitabların həyatı dəyişdirmək gücünə inanırıq.',
        footer_col1: 'KİTABXANA',
        footer_col2: 'ATMOSFER',
        footer_col3: 'ADMİN',
        piano_label: '🎹 PİANO ATMOSFERİ',
        btn_play: '▶ Çal',
        btn_pause: '⏸️ Pauza',
        timer_label: '⏱️ Taymer: ',
        btn_start: '▶ Başla',
        admin_eye: 'ADMİN PANELİ',
        admin_modal_title: 'Yeni Kitab Əlavə Et',
        lbl_book_title: 'Kitabın Adı *',
        lbl_author: 'Müəllif *',
        lbl_genre: 'Janr *',
        lbl_cover_file: 'Kitabın Şəklini Seç (Kompüter / Telefon)',
        lbl_cover_url: 'Və ya Şəkil Linki (URL)',
        lbl_spine_color: '3D Rəf Rəngi',
        lbl_pages: 'Səhifə Sayı',
        lbl_desc: 'Qısa Təsvir',
        btn_save_book: '+ KİTABI ƏLAVƏ ET',
        opt_none: '+ Rəfə əlavə et',
        opt_want: '🔖 Oxumaq istəyirəm',
        opt_reading: '📖 Oxuyuram',
        opt_read: '✅ Oxudum',
        no_books: 'Axtarışa uyğun kitab tapılmadı.',
        btn_logout: 'Çıxış',
        btn_login_nav: 'Giriş',
        all_genres: 'HAMISI',
        tab_home: 'Oxucuların Ən Çox Sevdikləri',
        tab_explore: 'Bütün Kitab Kolleksiyası',
        tab_favorites: '❤️ Favorit Kitablarım',
        tab_library: '📚 Mənim Kitabxanam'
    },
    en: {
        sys_heading: 'Library management system',
        form_heading: 'Librarian Login Form',
        btn_login_red: 'Login',
        lost_pass: 'Lost your password?',
        btn_fill_admin: 'Fill Admin',
        btn_new_acc: 'Register',
        btn_guest_browse: '📖 Browse as Guest',
        reset_title: 'Recover Password',
        lbl_user_or_email: 'Username or Email *',
        lbl_new_pass: 'New Password (min. 6 chars) *',
        btn_reset_save: 'Update Password',
        top_msg1: '📖 Every book opens a new world.',
        top_msg2: '☆ Stories that touch your soul, calm reading space',
        nav_home: 'HOME',
        nav_explore: 'BOOKS',
        nav_favorites: 'FAVORITES',
        nav_library: 'MY LIBRARY',
        nav_clubs: 'CLUBS & CO-READING',
        nav_random: 'RANDOM BOOK',
        btn_add_book: '+ Add Book',
        hero_eyebrow: 'DISCOVER. READ. GROW.',
        hero_title: 'Every book opens a new world.',
        hero_sub: 'Your next favorite story is just one page away.',
        hero_btn1: 'EXPLORE BOOKS →',
        hero_btn2: '🎲 RANDOM BOOK',
        hero_proof: 'Loved by 10,000+ readers',
        seal_top: 'New<br>Books',
        seal_sub: 'This Week!',
        feat1_t: 'PERSONAL LIBRARY',
        feat1_d: 'Track what you read & wishlists',
        feat2_d: 'Live piano while reading',
        feat3_t: 'READING TIMER',
        feat3_d: '25-minute focus session',
        feat4_t: 'MONTHLY GOAL',
        feat4_d: 'Follow your reading marathon',
        shelf_hint: 'Hover or click on a book on the shelf',
        cat_eye: 'BROWSE BY GENRE',
        cat_title: 'Find Your Next Read',
        cat_all: 'ALL GENRES →',
        books_eye: 'CURATED COLLECTION',
        books_all: 'ALL BOOKS →',
        search_ph: '🔍 Search by book title, author, or genre...',
        btn_reset: 'Reset',
        shelf_all: 'All',
        shelf_reading: '📖 Reading',
        shelf_read: '✅ Read',
        shelf_want: '🔖 Want to Read',
        goal_eye: '🎯 READING CHALLENGE',
        goal_title: 'Set Your Monthly Reading Goal',
        goal_desc: 'Set a monthly target and mark finished books to track your progress.',
        goal_btn: 'SAVE GOAL',
        footer_desc: 'Every book opens a new world. We believe in the power of stories to transform lives.',
        footer_col1: 'LIBRARY',
        footer_col2: 'ATMOSPHERE',
        footer_col3: 'ADMIN',
        piano_label: '🎹 PIANO ATMOSPHERE',
        btn_play: '▶ Play',
        btn_pause: '⏸️ Pause',
        timer_label: '⏱️ Timer: ',
        btn_start: '▶ Start',
        admin_eye: 'ADMIN PANEL',
        admin_modal_title: 'Add New Book',
        lbl_book_title: 'Book Title *',
        lbl_author: 'Author *',
        lbl_genre: 'Genre *',
        lbl_cover_file: 'Choose Book Cover Image (Upload)',
        lbl_cover_url: 'Or Cover Image URL',
        lbl_spine_color: '3D Shelf Spine Color',
        lbl_pages: 'Page Count',
        lbl_desc: 'Short Description',
        btn_save_book: '+ SAVE BOOK',
        opt_none: '+ Add to Shelf',
        opt_want: '🔖 Want to Read',
        opt_reading: '📖 Currently Reading',
        opt_read: '✅ Finished Reading',
        no_books: 'No books matched your search.',
        btn_logout: 'Logout',
        btn_login_nav: 'Login',
        all_genres: 'ALL',
        tab_home: "Readers' All-Time Favorites",
        tab_explore: 'Complete Book Collection',
        tab_favorites: '❤️ My Favorite Books',
        tab_library: '📚 My Personal Library'
    }
};

function t(k) { return (i18n[currentLang] && i18n[currentLang][k]) || i18n.az[k] || k; }

function applyLanguage() {
    document.documentElement.setAttribute('lang', currentLang);
    const label = currentLang === 'az' ? '🌐 AZ → EN' : '🌐 EN → AZ';
    document.getElementById('entryLangBtn').textContent = label;
    document.getElementById('mainLangBtn').textContent = label;

    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (key === 'seal_top') el.innerHTML = t(key);
        else el.textContent = t(key);
    });

    const sf = document.getElementById('searchField');
    if (sf) sf.placeholder = t('search_ph');
    const heading = document.getElementById('mainGridHeading');
    if (heading) heading.textContent = t('tab_' + currentSection);

    renderHeaderStatus();
    renderCategoryTiles();
    renderBookGrid();
    renderGoalProgress();
}

function toggleLanguage() {
    currentLang = currentLang === 'az' ? 'en' : 'az';
    localStorage.setItem('pine_lang', currentLang);
    applyLanguage();
}

function normalizeText(str) {
    return (str || '').toString().toLowerCase()
        .replace(/ə/g, 'e').replace(/ı/g, 'i').replace(/i̇/g, 'i')
        .replace(/ö/g, 'o').replace(/ü/g, 'u').replace(/ç/g, 'c')
        .replace(/ş/g, 's').replace(/ğ/g, 'g').replace(/\s+/g, ' ').trim();
}

function fillAdminEntry() {
    document.getElementById('entryUserInp').value = 'admin';
    document.getElementById('entryPassInp').value = 'admin123';
}

function showMainApp() {
    document.getElementById('entryLoginScreen').style.display = 'none';
    document.getElementById('mainLibraryApp').style.display = 'block';
}

function showEntryLogin() {
    document.getElementById('mainLibraryApp').style.display = 'none';
    document.getElementById('entryLoginScreen').style.display = 'flex';
}

function enterAsGuest() {
    showMainApp();
    loadBooksAndUser();
}

async function submitEntryLogin(e) {
    e.preventDefault();
    const login = document.getElementById('entryUserInp').value;
    const password = document.getElementById('entryPassInp').value;
    const res = await fetch('index.php?api=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ login, password })
    });
    const data = await res.json();
    if (data.success) {
        showMainApp();
        loadBooksAndUser();
    } else {
        alert(data.message || 'Giriş xətası!');
    }
}

async function submitRegister(e) {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const res = await fetch('index.php?api=register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.success) {
        closeModal('registerModal');
        showMainApp();
        loadBooksAndUser();
    } else {
        alert(data.message || 'Xəta!');
    }
}

async function submitPasswordReset(e) {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const res = await fetch('index.php?api=reset_password', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const data = await res.json();
    alert(data.message);
    if (data.success) {
        e.target.reset();
        closeModal('forgotPasswordModal');
    }
}

async function logoutUser() {
    await fetch('index.php?api=logout', { method: 'POST' });
    currentUser = null;
    showEntryLogin();
}

async function loadBooksAndUser() {
    const res = await fetch('index.php?api=books');
    const data = await res.json();
    allBooks = data.books || [];
    currentUser = data.user || null;
    if (currentUser) showMainApp();

    renderHeaderStatus();
    render3DShelf();
    renderCategoryTiles();
    renderBookGrid();
    renderGoalProgress();
}

function renderHeaderStatus() {
    const box = document.getElementById('userHeaderStatus');
    const qBtn = document.getElementById('adminQuickAddBtn');
    const sBtn = document.getElementById('adminSectionAddBtn');
    const isAdmin = currentUser && Number(currentUser.is_admin) === 1;

    if (qBtn) qBtn.style.display = isAdmin ? 'inline-block' : 'none';
    if (sBtn) sBtn.style.display = isAdmin ? 'inline-block' : 'none';

    if (currentUser) {
        box.innerHTML = `<span style="font-size:0.78rem; font-weight:600;">👤 ${currentUser.name}</span>
                         <button class="dock-btn light" onclick="logoutUser()">${t('btn_logout')}</button>`;
    } else {
        box.innerHTML = `<button class="dock-btn" onclick="showEntryLogin()">${t('btn_login_nav')}</button>`;
    }
}

function render3DShelf() {
    const shelf = document.getElementById('interactive3DShelf');
    if (!shelf) return;
    const colors = ['#253024', '#6E1E1E', '#B08962', '#1F2426', '#2B3A4A', '#4A3525', '#3B4D3B', '#1C1C1C'];
    shelf.innerHTML = allBooks.slice(0, 9).map((b, idx) => `
        <div class="book-3d-item" onclick="this.classList.toggle('open-face')">
            <div class="book-3d-spine" style="background:${b.cover_color || colors[idx % colors.length]};">${b.title.toUpperCase()}</div>
            <div class="book-3d-front" ondblclick="openBookDetail(${b.id})">
                <img src="${b.cover_image}" alt="${b.title}">
                <div class="book-3d-caption"><strong>${b.title}</strong><br><small>${b.author}</small></div>
            </div>
        </div>
    `).join('');
}

function renderCategoryTiles() {
    const wrap = document.getElementById('categoryRow');
    if (!wrap) return;
    const genres = ['ALL', ...new Set(allBooks.map(b => b.genre))].slice(0, 6);
    const icons = ['📖', '🏛️', '🌿', '🤍', '✨', '🕯️'];
    wrap.innerHTML = genres.map((g, i) => `
        <div class="cat-tile ${currentGenre === g ? 'active' : ''}" onclick="chooseGenre('${g.replace(/'/g, "\\'")}')">
            <div class="cat-tile-icon">${icons[i % icons.length]}</div>
            <h4>${g === 'ALL' ? t('all_genres') : g}</h4>
            <span>${g === 'ALL' ? allBooks.length + ' books' : ''}</span>
        </div>
    `).join('');
}

function chooseGenre(g) { currentGenre = g; renderCategoryTiles(); renderBookGrid(); }

function navigateTab(tab, el) {
    currentSection = tab;
    document.querySelectorAll('.nav-menu a').forEach(a => a.classList.remove('active'));
    if (el) el.classList.add('active');
    document.getElementById('mainGridHeading').textContent = t('tab_' + tab);
    document.getElementById('myLibraryTabs').style.display = (tab === 'library') ? 'flex' : 'none';
    renderBookGrid();
    document.getElementById('booksSection').scrollIntoView({ behavior: 'smooth' });
}

function filterMyShelf(st) { shelfFilter = st; renderBookGrid(); }

function clearSearchAndFilters() {
    searchTerm = ''; currentGenre = 'ALL';
    document.getElementById('searchField').value = '';
    renderCategoryTiles(); renderBookGrid();
}

function renderBookGrid() {
    const grid = document.getElementById('bookShowcaseGrid');
    if (!grid) return;
    document.getElementById('favCounterBadge').textContent = allBooks.filter(b => b.is_favorite).length;
    const isAdmin = currentUser && Number(currentUser.is_admin) === 1;

    const filtered = allBooks.filter(book => {
        if (currentSection === 'favorites' && !book.is_favorite) return false;
        if (currentSection === 'library') {
            if (book.user_status === 'none') return false;
            if (shelfFilter !== 'all' && book.user_status !== shelfFilter) return false;
        }
        if (currentGenre !== 'ALL' && normalizeText(book.genre) !== normalizeText(currentGenre)) return false;
        if (searchTerm) {
            const hay = normalizeText(`${book.title} ${book.author} ${book.genre} ${book.description || ''}`);
            if (!hay.includes(searchTerm)) return false;
        }
        return true;
    });

    if (!filtered.length) {
        grid.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:32px; color:var(--text-muted);">${t('no_books')}</div>`;
        return;
    }

    grid.innerHTML = filtered.map(book => {
        const stars = [1, 2, 3, 4, 5].map(n => `
            <span class="pine-star ${n <= (book.user_rating || Math.round(book.avg_rating)) ? 'on' : ''}" onclick="interactBook(${book.id}, { rating: ${n} })">★</span>
        `).join('');
        const delBtn = isAdmin ? `<button onclick="adminDeleteBook(${book.id})" style="background:#9B2226; color:#fff; border:none; border-radius:4px; padding:5px 8px; font-size:0.72rem; cursor:pointer;">🗑️</button>` : '';

        return `
            <div class="pine-book-card">
                <div class="pine-cover-frame" style="background:${book.cover_color}">
                    <img src="${book.cover_image}" alt="${book.title}" onclick="openBookDetail(${book.id})">
                    <button class="card-heart-btn" onclick="interactBook(${book.id}, { is_favorite: ${!book.is_favorite} })">${book.is_favorite ? '❤️' : '🤍'}</button>
                </div>
                <div class="pine-book-title" onclick="openBookDetail(${book.id})">${book.title}</div>
                <div class="pine-book-author">${book.author}</div>
                <div class="pine-stars-row">${stars}<span style="font-size:0.7rem; color:var(--text-muted); margin-left:4px;">(${book.avg_rating})</span></div>
                <div class="pine-bottom-action">
                    <select class="pine-shelf-select" onchange="interactBook(${book.id}, { status: this.value })">
                        <option value="none" ${book.user_status === 'none' ? 'selected' : ''}>${t('opt_none')}</option>
                        <option value="want_to_read" ${book.user_status === 'want_to_read' ? 'selected' : ''}>${t('opt_want')}</option>
                        <option value="reading" ${book.user_status === 'reading' ? 'selected' : ''}>${t('opt_reading')}</option>
                        <option value="read" ${book.user_status === 'read' ? 'selected' : ''}>${t('opt_read')}</option>
                    </select>
                    ${delBtn}
                </div>
            </div>
        `;
    }).join('');
}

async function interactBook(bookId, payload) {
    if (!currentUser) { showEntryLogin(); return; }
    await fetch('index.php?api=interact', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ book_id: bookId, ...payload })
    });
    loadBooksAndUser();
}

function previewBookCover(input) {
    const img = document.getElementById('coverPreviewImg');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
        reader.readAsDataURL(input.files[0]);
    }
}

async function adminCreateBook(e) {
    e.preventDefault();
    const res = await fetch('index.php?api=add_book', { method: 'POST', body: new FormData(e.target) });
    const data = await res.json();
    if (data.success) {
        e.target.reset();
        document.getElementById('coverPreviewImg').style.display = 'none';
        closeModal('adminBookModal');
        loadBooksAndUser();
    } else alert(data.message || 'Xəta!');
}

async function adminDeleteBook(id) {
    if (!confirm(currentLang === 'az' ? 'Kitabı silmək istədiyinizə əminsiniz?' : 'Delete this book?')) return;
    await fetch('index.php?api=delete_book', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id })
    });
    loadBooksAndUser();
}

function openBookDetail(id) {
    const b = allBooks.find(x => Number(x.id) === Number(id));
    if (!b) return;
    document.getElementById('bookDetailContent').innerHTML = `
        <img src="${b.cover_image}" style="width:145px; height:215px; object-fit:cover; border-radius:6px; margin:0 auto 14px; display:block;">
        <span class="eyebrow-label">${b.genre} • ${b.pages} səh.</span>
        <h3 style="font-size:1.8rem; margin:4px 0;">${b.title}</h3>
        <p style="font-weight:600; color:var(--tan-gold); margin-bottom:10px;">${b.author}</p>
        <p style="font-size:0.85rem; color:var(--text-muted); margin-bottom:18px;">${b.description || ''}</p>
        <button class="btn-pine" onclick="interactBook(${b.id}, { status: 'want_to_read' }); closeModal('bookDetailModal');">${t('opt_want')}</button>
    `;
    openModal('bookDetailModal');
}

function openRandomBook() {
    if (!allBooks.length) return;
    openBookDetail(allBooks[Math.floor(Math.random() * allBooks.length)].id);
}

function renderGoalProgress() {
    const readCount = allBooks.filter(b => b.user_status === 'read').length;
    const goal = currentUser ? Number(currentUser.monthly_goal) : 5;
    const pct = Math.min(100, Math.round((readCount / goal) * 100));
    document.getElementById('goalProgressBar').style.width = pct + '%';
    document.getElementById('goalStatusText').textContent = currentLang === 'az'
        ? `${readCount} / ${goal} kitab oxundu (${pct}%)` : `${readCount} / ${goal} books read (${pct}%)`;
    document.getElementById('monthlyGoalInput').value = goal;
}

async function updateMonthlyGoal() {
    if (!currentUser) { showEntryLogin(); return; }
    await fetch('index.php?api=goal', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ monthly_goal: document.getElementById('monthlyGoalInput').value })
    });
    loadBooksAndUser();
}

/* BİRGƏ OXUMA & OXU KLUBLARI (Görünüşə toxunmadan Modal daxilində) */
async function openCommunityModal(tab = 'clubs') {
    openModal('communityModal');
    switchCommunityTab(tab);
    const bookOpts = allBooks.map(b => `<option value="${b.id}">${b.title}</option>`).join('');
    document.getElementById('clubBookSelect').innerHTML = `<option value="">-- Kitab seçin (istəyə bağlı) --</option>` + bookOpts;
    document.getElementById('sessionBookSelect').innerHTML = `<option value="">-- Hansı kitabı oxudunuz? --</option>` + bookOpts;
    await loadCommunityData();
}

function switchCommunityTab(tab) {
    ['clubs', 'birge', 'leaders'].forEach(id => {
        document.getElementById('commPane_' + id).style.display = (id === tab) ? 'block' : 'none';
    });
}

async function loadCommunityData() {
    const res = await fetch('index.php?api=community');
    const data = await res.json();

    const clubsList = document.getElementById('clubsListBox');
    clubsList.innerHTML = (data.clubs || []).map(c => `
        <div class="comm-item">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                <strong>${c.name}</strong>
                <span style="font-size:0.72rem; color:var(--tan-gold);">👥 ${c.member_count} üzv</span>
            </div>
            <p style="font-size:0.8rem; color:var(--text-muted); margin:4px 0;">${c.description || ''}</p>
            ${c.book_title ? `<div style="font-size:0.74rem; margin-bottom:8px;">📖 Oxunan kitab: <b>${c.book_title}</b></div>` : ''}
            <div style="display:flex; gap:8px; margin-top:6px;">
                <button type="button" class="dock-btn" onclick="openClubChat(${c.id}, '${c.name.replace(/'/g, "\\'")}')">💬 Müzakirə</button>
                <button type="button" class="dock-btn light" onclick="toggleJoinClub(${c.id})">${c.is_member ? '✓ Qoşulmusunuz' : '+ Qoşul'}</button>
            </div>
        </div>
    `).join('') || '<p style="font-size:0.82rem; color:var(--text-muted);">Hələ klub yoxdur.</p>';

    const leadersBox = document.getElementById('leadersListBox');
    leadersBox.innerHTML = (data.leaders || []).map((l, idx) => `
        <div class="comm-item" style="display:flex; justify-content:space-between; align-items:center;">
            <div>
                <strong>#${idx + 1} ${l.name}</strong>
                <div style="font-size:0.74rem; color:var(--text-muted);">${l.session_count} oxu sessiyası</div>
            </div>
            <div style="text-align:right;">
                <strong style="color:var(--tan-gold);">${l.total_minutes} dəq</strong>
                <div style="font-size:0.74rem;">${l.total_pages} səhifə</div>
            </div>
        </div>
    `).join('');

    const sessionsBox = document.getElementById('recentSessionsBox');
    sessionsBox.innerHTML = (data.sessions || []).map(s => `
        <div class="chat-msg">
            <b>${s.user_name}</b> • ${s.book_title || 'Sərbəst oxu'} — <span style="color:var(--tan-gold); font-weight:600;">${s.minutes} dəq (${s.pages_read} səh.)</span>
        </div>
    `).join('') || '<p style="font-size:0.8rem; color:var(--text-muted);">Hələ sessiya qeyd edilməyib.</p>';
}

async function createClubSubmit(e) {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const res = await fetch('index.php?api=create_club', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.success) { e.target.reset(); loadCommunityData(); }
    else alert(data.message || 'Xəta!');
}

async function toggleJoinClub(clubId) {
    const res = await fetch('index.php?api=join_club', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ club_id: clubId })
    });
    const data = await res.json();
    if (data.success) loadCommunityData();
    else alert(data.message || 'Daxil olun!');
}

async function openClubChat(clubId, clubName) {
    activeClubId = clubId;
    document.getElementById('clubChatArea').style.display = 'block';
    document.getElementById('activeClubTitle').textContent = '💬 ' + clubName;
    const res = await fetch('index.php?api=club_messages&club_id=' + clubId);
    const data = await res.json();
    document.getElementById('clubMessagesFeed').innerHTML = (data.messages || []).map(m => `
        <div class="chat-msg"><b>${m.user_name}:</b> ${m.message}</div>
    `).join('') || '<p style="font-size:0.8rem; color:var(--text-muted);">İlk mesajı siz yazın.</p>';
}

async function sendClubMessage(e) {
    e.preventDefault();
    if (!activeClubId) return;
    const inp = document.getElementById('clubMsgInput');
    const res = await fetch('index.php?api=post_message', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ club_id: activeClubId, message: inp.value })
    });
    const data = await res.json();
    if (data.success) {
        inp.value = '';
        openClubChat(activeClubId, document.getElementById('activeClubTitle').textContent.replace('💬 ', ''));
    } else alert(data.message || 'Daxil olun!');
}

async function logReadingSessionSubmit(e) {
    e.preventDefault();
    const payload = Object.fromEntries(new FormData(e.target).entries());
    const res = await fetch('index.php?api=log_session', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.success) { e.target.reset(); loadCommunityData(); }
    else alert(data.message || 'Daxil olun!');
}

function toggleDarkMode() {
    const nxt = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', nxt);
    localStorage.setItem('pine_theme', nxt);
    document.getElementById('themeBtn').textContent = nxt === 'dark' ? '☀️' : '🌙';
}

let valseCtx = null, valsePlaying = false, valseTimer = null;
function toggleEvgenyValse() {
    const btn = document.getElementById('valsePlayBtn');
    if (valsePlaying) { clearInterval(valseTimer); valsePlaying = false; btn.textContent = t('btn_play'); return; }
    if (!valseCtx) valseCtx = new (window.AudioContext || window.webkitAudioContext)();
    if (valseCtx.state === 'suspended') valseCtx.resume();
    valsePlaying = true; btn.textContent = t('btn_pause');
    const notes = [587.33, 466.16, 392.00, 369.99, 392.00, 440.00, 466.16, 392.00, 311.13, 622.25, 523.25, 392.00];
    let i = 0;
    const playNote = () => {
        const now = valseCtx.currentTime, osc = valseCtx.createOscillator(), g = valseCtx.createGain();
        osc.type = 'triangle'; osc.frequency.setValueAtTime(notes[i % notes.length], now);
        g.gain.setValueAtTime(0.001, now); g.gain.linearRampToValueAtTime(0.08, now + 0.02);
        g.gain.exponentialRampToValueAtTime(0.0001, now + 0.9);
        osc.connect(g); g.connect(valseCtx.destination); osc.start(now); osc.stop(now + 0.95); i++;
    };
    playNote(); valseTimer = setInterval(playNote, 440);
}

let secLeft = 25 * 60, tHandle = null, tOn = false;
function toggleReadingTimer() {
    const btn = document.getElementById('timerBtn');
    if (tOn) { clearInterval(tHandle); tOn = false; btn.textContent = t('btn_start'); }
    else {
        tOn = true; btn.textContent = t('btn_pause');
        tHandle = setInterval(() => {
            if (secLeft > 0) { secLeft--; paintClock(); }
            else { clearInterval(tHandle); tOn = false; btn.textContent = t('btn_start'); }
        }, 1000);
    }
}
function resetReadingTimer() { clearInterval(tHandle); tOn = false; secLeft = 25 * 60; document.getElementById('timerBtn').textContent = t('btn_start'); paintClock(); }
function paintClock() { document.getElementById('clockText').textContent = `${String(Math.floor(secLeft / 60)).padStart(2, '0')}:${String(secLeft % 60).padStart(2, '0')}`; }

function openModal(id) { document.getElementById(id).classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }

document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('pine_theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    document.getElementById('themeBtn').textContent = savedTheme === 'dark' ? '☀️' : '🌙';

    const sf = document.getElementById('searchField');
    sf.addEventListener('input', e => { searchTerm = normalizeText(e.target.value); renderBookGrid(); });
    sf.addEventListener('keyup', e => { searchTerm = normalizeText(e.target.value); renderBookGrid(); });

    applyLanguage();
    loadBooksAndUser();
});
