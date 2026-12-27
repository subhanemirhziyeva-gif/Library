<!DOCTYPE html>
<html lang="az" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAGE & PINE — Library Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- 1. GİRİŞ EKRANI -->
    <div id="entryLoginScreen">
        <div class="entry-top-controls">
            <button type="button" class="entry-pill-btn" onclick="toggleLanguage()" id="entryLangBtn">🌐 AZ / EN</button>
            <button type="button" class="entry-pill-btn" onclick="enterAsGuest()" data-i18n="btn_guest_browse">📖 Qonaq kimi bax</button>
        </div>

        <div class="entry-center-wrap">
            <h1 class="entry-main-heading" data-i18n="sys_heading">Library management system</h1>
            <div class="librarian-login-box">
                <h2 data-i18n="form_heading">Librarian Login Form</h2>
                <form onsubmit="submitEntryLogin(event)">
                    <input type="text" id="entryUserInp" class="lib-input" placeholder="Username / E-poçt (admin)" required>
                    <input type="password" id="entryPassInp" class="lib-input" placeholder="Password (admin123)" required>
                    <div class="lib-actions-row">
                        <button type="submit" class="btn-lib-red" data-i18n="btn_login_red">Login</button>
                        <button type="button" class="lost-pass-link" onclick="openModal('forgotPasswordModal')" data-i18n="lost_pass">Lost your password?</button>
                    </div>
                </form>
                <div class="entry-quick-hints">
                    <span><b>Admin:</b> admin / admin123</span>
                    <div style="display:flex; gap:6px;">
                        <button type="button" class="dock-btn" onclick="fillAdminEntry()" data-i18n="btn_fill_admin">Admin Doldur</button>
                        <button type="button" class="dock-btn light" onclick="openModal('registerModal')" data-i18n="btn_new_acc">Qeydiyyat</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="entry-footer-bar">© 2026 Page & Pine — Library Management System. All rights reserved.</div>
    </div>

    <!-- 2. ƏSAS KİTABXANA SƏHİFƏSİ (Mövcud görünüş tam qorunub) -->
    <div id="mainLibraryApp">
        <div class="top-announcement">
            <span data-i18n="top_msg1">📖 Hər kitab yeni bir dünya açır.</span>
            <span data-i18n="top_msg2">☆ Ruhunuza toxunan hekayələr, sakit oxu mühiti</span>
            <div style="display:flex; align-items:center; gap:10px;">
                <span>🎧 Evgeny Grinko - Valse</span>
                <button type="button" class="lang-switch-btn" id="mainLangBtn" onclick="toggleLanguage()">🌐 AZ / EN</button>
            </div>
        </div>

        <nav class="navbar">
            <a class="brand-logo" onclick="navigateTab('home')">
                <div class="brand-icon-box">📖</div>
                <div>
                    <div class="brand-name">PAGE & PINE</div>
                    <span class="brand-tagline">BOOK LIBRARY</span>
                </div>
            </a>

            <ul class="nav-menu">
                <li><a class="active" onclick="navigateTab('home', this)" data-i18n="nav_home">ANA SƏHİFƏ</a></li>
                <li><a onclick="navigateTab('explore', this)" data-i18n="nav_explore">KİTABLAR</a></li>
                <li><a onclick="navigateTab('favorites', this)" data-i18n="nav_favorites">FAVORİTLƏR</a></li>
                <li><a onclick="navigateTab('library', this)" data-i18n="nav_library">MƏNİM KİTABXANAM</a></li>
                <li><a onclick="openCommunityModal('clubs')" data-i18n="nav_clubs">BİRGƏ OXU & KLUBLAR</a></li>
                <li><a onclick="openRandomBook()" data-i18n="nav_random">TƏSADÜFİ KİTAB</a></li>
            </ul>

            <div class="nav-icons">
                <button type="button" id="adminQuickAddBtn" class="admin-add-pill" style="display:none;" onclick="openModal('adminBookModal')" data-i18n="btn_add_book">+ Kitab Əlavə Et</button>
                <button class="nav-icon-btn" onclick="document.getElementById('searchField').focus()">🔍</button>
                <button class="nav-icon-btn" id="themeBtn" onclick="toggleDarkMode()">🌙</button>
                <button class="nav-icon-btn" onclick="navigateTab('favorites')">❤️ <span class="fav-counter" id="favCounterBadge">0</span></button>
                <div id="userHeaderStatus" style="display:flex; align-items:center; gap:8px;"></div>
            </div>
        </nav>

        <section class="hero-wrapper">
            <div class="hero-left">
                <div class="hero-eyebrow" data-i18n="hero_eyebrow">DISCOVER. READ. GROW.</div>
                <h1 data-i18n="hero_title">Hər kitab yeni bir dünya açır.</h1>
                <p data-i18n="hero_sub">Növbəti sevimli hekayən cəmi bir səhifə uzaqlıqdadır.</p>
                <div class="hero-cta-row">
                    <button class="btn-pine" onclick="navigateTab('explore')" data-i18n="hero_btn1">KİTABLARI KƏŞF ET →</button>
                    <button class="btn-cream-outline" onclick="openRandomBook()" data-i18n="hero_btn2">🎲 TƏSADÜFİ KİTAB</button>
                </div>
                <div class="hero-social-proof">
                    <div class="avatar-stack">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=100&q=80" alt="">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=100&q=80" alt="">
                    </div>
                    <div>
                        <div class="proof-stars">★★★★★</div>
                        <div class="proof-text" data-i18n="hero_proof">10,000+ oxucu tərəfindən sevilir</div>
                    </div>
                </div>
            </div>

            <div class="hero-right">
                <div class="scene-table">
                    <div class="cozy-candle-unit">
                        <div class="candle-aura"></div>
                        <div class="candle-flame"></div>
                        <div class="candle-wax"></div>
                    </div>
                    <div class="book-stack-display">
                        <div class="upright-hero-book">
                            <img src="uploads/covers/geceyari-kitabxanasi.png" alt="">
                        </div>
                        <div class="horizontal-spines">
                            <div class="spine spine-1"><span>Atomik Vərdişlər</span><small>Ceyms Klir</small></div>
                            <div class="spine spine-2"><span>ÇƏRPƏLƏNG UÇURAN</span><small>Xalid Hüseyni</small></div>
                            <div class="spine spine-3"><span>KİMYAGƏR</span><small>Paulo Koelyo</small></div>
                            <div class="spine spine-4"><span>CİNAYƏT VƏ CƏZA</span><small>F. Dostoyevski</small></div>
                        </div>
                    </div>
                </div>
                <div class="round-arrival-seal">
                    <strong data-i18n="seal_top">Yeni<br>Kitablar</strong>
                    <span data-i18n="seal_sub">Bu Həftə!</span>
                </div>
            </div>
        </section>

        <div class="floating-features-bar">
            <div class="f-box"><span class="f-box-icon">📚</span><div><h4 data-i18n="feat1_t">ŞƏXSİ KİTABXANA</h4><p data-i18n="feat1_d">Oxuduqların və siyahıların</p></div></div>
            <div class="f-box"><span class="f-box-icon">🎹</span><div><h4>EVGENY GRINKO - VALSE</h4><p data-i18n="feat2_d">Oxu zamanı canlı piano</p></div></div>
            <div class="f-box"><span class="f-box-icon">⏱️</span><div><h4 data-i18n="feat3_t">OXUMA TAYMERİ</h4><p data-i18n="feat3_d">25 dəqiqəlik fokus rejimi</p></div></div>
            <div class="f-box" style="cursor:pointer;" onclick="openCommunityModal('clubs')"><span class="f-box-icon">🤝</span><div><h4>BİRGƏ OXU & KLUBLAR</h4><p>Oxu klubları və liderlər cədvəli</p></div></div>
        </div>

        <section class="container">
            <div class="reading-hour-stage">
                <div class="reading-hour-header">
                    <div class="reading-hour-pill"><span>Motion Shelf</span><span>•</span><span data-i18n="shelf_hint">Kitabın üzərinə gəlin və ya klikləyin</span></div>
                    <div class="reading-hour-arc-title"><span class="small-italic">The</span> Reading <span class="small-italic">Hour</span></div>
                </div>
                <div class="shelf-3d-row" id="interactive3DShelf"></div>
                <div class="wooden-desk-plank"></div>
            </div>
        </section>

        <section class="container">
            <div class="section-top">
                <div>
                    <span class="eyebrow-label" data-i18n="cat_eye">JANRLARA GÖRƏ AXTAR</span>
                    <h2 class="section-heading" data-i18n="cat_title">Növbəti Kitabını Tap</h2>
                </div>
                <a class="view-all-link" onclick="chooseGenre('ALL')" data-i18n="cat_all">BÜTÜN JANRLAR →</a>
            </div>
            <div class="category-cards-row" id="categoryRow"></div>
        </section>

        <section class="container" id="booksSection">
            <div class="section-top">
                <div>
                    <span class="eyebrow-label" data-i18n="books_eye">SEÇİLMİŞ ƏSƏRLƏR</span>
                    <h2 class="section-heading" id="mainGridHeading">Oxucuların Ən Çox Sevdikləri</h2>
                </div>
                <div style="display:flex; gap:10px; align-items:center;">
                    <button type="button" id="adminSectionAddBtn" class="admin-add-pill" style="display:none;" onclick="openModal('adminBookModal')" data-i18n="btn_add_book">+ Kitab Əlavə Et</button>
                    <a class="view-all-link" onclick="navigateTab('explore')" data-i18n="books_all">BÜTÜN KİTABLAR →</a>
                </div>
            </div>

            <div class="search-bar-box">
                <input type="text" id="searchField" class="search-field" placeholder="🔍 Kitabın adına, müəllifinə və ya janrına görə axtar...">
                <button type="button" class="btn-cream-outline" onclick="clearSearchAndFilters()" data-i18n="btn_reset">Sıfırla</button>
            </div>

            <div id="myLibraryTabs" style="display:none; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
                <button class="btn-cream-outline" style="padding:8px 16px;" onclick="filterMyShelf('all')" data-i18n="shelf_all">Hamısı</button>
                <button class="btn-cream-outline" style="padding:8px 16px;" onclick="filterMyShelf('reading')" data-i18n="shelf_reading">📖 Oxuyuram</button>
                <button class="btn-cream-outline" style="padding:8px 16px;" onclick="filterMyShelf('read')" data-i18n="shelf_read">✅ Oxudum</button>
                <button class="btn-cream-outline" style="padding:8px 16px;" onclick="filterMyShelf('want_to_read')" data-i18n="shelf_want">🔖 Oxumaq İstədiklərim</button>
            </div>

            <div class="book-showcase-grid" id="bookShowcaseGrid"></div>
        </section>

        <section class="community-challenge-banner">
            <div class="banner-left-content">
                <span class="eyebrow-label" style="color:#C6A47E;" data-i18n="goal_eye">🎯 OXUMA MARAFONU</span>
                <h2 data-i18n="goal_title">Aylıq Kitab Oxuma Hədəfini Təyin Et</h2>
                <p style="font-size:0.85rem; color:#D0CCC2;" data-i18n="goal_desc">Özünə aylıq kitab hədəfi qoy və oxuduğun əsərləri işarələyərək irəliləyişini izlə.</p>
                <div class="goal-bar-bg"><div class="goal-bar-fill" id="goalProgressBar" style="width:0%;"></div></div>
                <strong id="goalStatusText" style="font-size:0.86rem;">0 / 5 kitab oxundu (0%)</strong>
                <div class="goal-form-inline">
                    <input type="number" id="monthlyGoalInput" min="1" max="100" value="5">
                    <button class="btn-tan" onclick="updateMonthlyGoal()" data-i18n="goal_btn">HƏDƏFİ SAXLA</button>
                </div>
            </div>
            <div class="banner-right-photo"></div>
        </section>

        <footer class="pine-footer">
            <div class="pine-footer-grid">
                <div>
                    <h3 style="color:#fff; font-size:1.45rem; letter-spacing:0.08em; margin-bottom:10px;">PAGE & PINE</h3>
                    <p style="font-size:0.8rem; color:#C3BEB2;" data-i18n="footer_desc">Hər kitab yeni bir dünya açır.</p>
                </div>
                <div>
                    <h4 data-i18n="footer_col1">KİTABXANA</h4>
                    <ul><li data-i18n="nav_explore">Kitablar</li><li data-i18n="nav_favorites">Favoritlər</li><li data-i18n="nav_library">Mənim Kitabxanam</li></ul>
                </div>
                <div>
                    <h4 data-i18n="footer_col2">ATMOSFER</h4>
                    <ul><li>Evgeny Grinko - Valse</li><li>3D Reading Hour Shelf</li><li>Birgə Oxu & Klublar</li></ul>
                </div>
                <div>
                    <h4 data-i18n="footer_col3">ADMİN</h4>
                    <ul><li>Username: admin</li><li>Password: admin123</li></ul>
                </div>
            </div>
            <div style="text-align:center; padding-top:20px; font-size:0.74rem; color:#9A968C;">© 2026 Page & Pine Book Library.</div>
        </footer>

        <div class="valse-timer-dock">
            <div class="dock-line" style="margin-bottom:8px;">
                <div>
                    <div style="font-size:0.68rem; color:var(--tan-gold); font-weight:700;" data-i18n="piano_label">🎹 PİANO ATMOSFERİ</div>
                    <div style="font-size:0.8rem; font-weight:700;">Evgeny Grinko — Valse</div>
                </div>
                <button class="dock-btn" id="valsePlayBtn" onclick="toggleEvgenyValse()" data-i18n="btn_play">▶ Çal</button>
            </div>
            <hr style="border:none; border-top:1px solid var(--border-line); margin:8px 0;">
            <div class="dock-line">
                <div>
                    <span style="font-size:0.72rem; color:var(--text-muted);" data-i18n="timer_label">⏱️ Taymer: </span>
                    <strong id="clockText" style="font-family:monospace; font-size:1.05rem; color:var(--tan-gold);">25:00</strong>
                </div>
                <div style="display:flex; gap:5px;">
                    <button class="dock-btn" id="timerBtn" onclick="toggleReadingTimer()" data-i18n="btn_start">▶ Başla</button>
                    <button class="dock-btn light" onclick="resetReadingTimer()">↺</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODALLAR -->
    <div class="modal-overlay" id="communityModal">
        <div class="modal-card">
            <button class="modal-x" onclick="closeModal('communityModal')">×</button>
            <span class="eyebrow-label">PAGE & PINE COMMUNITY</span>
            <h2 style="font-size:1.85rem; margin-bottom:12px;">Birgə Oxu və Oxu Klubları</h2>

            <div class="comm-tabs">
                <button type="button" class="dock-btn" onclick="switchCommunityTab('clubs')">📚 Oxu Klubları</button>
                <button type="button" class="dock-btn light" onclick="switchCommunityTab('birge')">⏱️ Birgə Oxu Qeydi</button>
                <button type="button" class="dock-btn light" onclick="switchCommunityTab('leaders')">🏆 Liderlər Cədvəli</button>
            </div>

            <!-- Klublar -->
            <div id="commPane_clubs">
                <div id="clubsListBox"></div>

                <div id="clubChatArea" style="display:none; margin-top:14px; padding-top:12px; border-top:1px solid var(--border-line);">
                    <strong id="activeClubTitle" style="font-size:0.95rem;">💬 Müzakirə</strong>
                    <div id="clubMessagesFeed" class="chat-box"></div>
                    <form onsubmit="sendClubMessage(event)" style="display:flex; gap:8px;">
                        <input type="text" id="clubMsgInput" placeholder="Fikrinizi yazın..." required style="flex:1; padding:8px 10px; border:1px solid var(--border-line); border-radius:6px; background:var(--cream-bg); color:var(--text-dark);">
                        <button type="submit" class="dock-btn">Göndər</button>
                    </form>
                </div>

                <details style="margin-top:14px;">
                    <summary style="cursor:pointer; font-size:0.82rem; font-weight:700; color:var(--tan-gold);">+ Yeni Oxu Klubu Yarat</summary>
                    <form onsubmit="createClubSubmit(event)" style="margin-top:10px;">
                        <div class="field-wrap"><label>Klubun Adı *</label><input type="text" name="name" required></div>
                        <div class="field-wrap"><label>Seçilmiş Kitab</label><select name="book_id" id="clubBookSelect"></select></div>
                        <div class="field-wrap"><label>Qısa Təsvir</label><textarea name="description" rows="2"></textarea></div>
                        <button type="submit" class="btn-pine" style="width:100%; justify-content:center;">Klubu Yarat</button>
                    </form>
                </details>
            </div>

            <!-- Birgə Oxu Sessiyası -->
            <div id="commPane_birge" style="display:none;">
                <form onsubmit="logReadingSessionSubmit(event)">
                    <div class="field-wrap"><label>Oxuduğunuz Kitab</label><select name="book_id" id="sessionBookSelect"></select></div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div class="field-wrap"><label>Müddət (dəqiqə) *</label><input type="number" name="minutes" value="25" min="1" max="600" required></div>
                        <div class="field-wrap"><label>Oxunan Səhifə</label><input type="number" name="pages_read" value="15" min="0" max="2000"></div>
                    </div>
                    <button type="submit" class="btn-pine" style="width:100%; justify-content:center;">Oxu Sessiyasını Paylaş</button>
                </form>
                <h4 style="margin-top:16px; font-size:0.82rem; text-transform:uppercase; color:var(--tan-gold);">Son Birgə Oxu Sessiyaları</h4>
                <div id="recentSessionsBox" class="chat-box"></div>
            </div>

            <!-- Liderlər -->
            <div id="commPane_leaders" style="display:none;">
                <div id="leadersListBox"></div>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="forgotPasswordModal">
        <div class="modal-card">
            <button class="modal-x" onclick="closeModal('forgotPasswordModal')">×</button>
            <span class="eyebrow-label">PASSWORD RECOVERY</span>
            <h2 style="font-size:1.85rem; margin-bottom:12px;" data-i18n="reset_title">Şifrəni Bərpa Et</h2>
            <form onsubmit="submitPasswordReset(event)">
                <div class="field-wrap"><label data-i18n="lbl_user_or_email">İstifadəçi adı və ya E-poçt *</label><input type="text" name="login" required></div>
                <div class="field-wrap"><label data-i18n="lbl_new_pass">Yeni Şifrə (min. 6 simvol) *</label><input type="password" name="new_password" required minlength="6"></div>
                <button type="submit" class="btn-lib-red" style="width:100%;" data-i18n="btn_reset_save">Şifrəni Yenilə</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="registerModal">
        <div class="modal-card">
            <button class="modal-x" onclick="closeModal('registerModal')">×</button>
            <h2 style="font-size:1.85rem; margin-bottom:12px;" data-i18n="btn_new_acc">Yeni Hesab Yarat</h2>
            <form onsubmit="submitRegister(event)">
                <div class="field-wrap"><label>Ad Soyad *</label><input type="text" name="name" required></div>
                <div class="field-wrap"><label>Username *</label><input type="text" name="username" required></div>
                <div class="field-wrap"><label>E-poçt *</label><input type="email" name="email" required></div>
                <div class="field-wrap"><label>Şifrə (min. 6 simvol) *</label><input type="password" name="password" required minlength="6"></div>
                <button type="submit" class="btn-pine" style="width:100%; justify-content:center;" data-i18n="btn_new_acc">Qeydiyyat</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="adminBookModal">
        <div class="modal-card">
            <button class="modal-x" onclick="closeModal('adminBookModal')">×</button>
            <span class="eyebrow-label" data-i18n="admin_eye">ADMİN PANELİ</span>
            <h2 style="font-size:1.85rem; margin-bottom:14px;" data-i18n="admin_modal_title">Yeni Kitab Əlavə Et</h2>
            <form onsubmit="adminCreateBook(event)" enctype="multipart/form-data">
                <div class="field-wrap"><label data-i18n="lbl_book_title">Kitabın Adı *</label><input type="text" name="title" required></div>
                <div class="field-wrap"><label data-i18n="lbl_author">Müəllif *</label><input type="text" name="author" required></div>
                <div class="field-wrap"><label data-i18n="lbl_genre">Janr *</label><input type="text" name="genre" required></div>
                <div class="field-wrap">
                    <label data-i18n="lbl_cover_file">Kitabın Şəklini Seç (Kompüter / Telefon)</label>
                    <input type="file" name="cover_file" accept="image/*" onchange="previewBookCover(this)">
                    <img id="coverPreviewImg" style="display:none; width:95px; height:138px; object-fit:cover; border-radius:6px; margin-top:8px;">
                </div>
                <div class="field-wrap"><label data-i18n="lbl_cover_url">Və ya Şəkil Linki (URL)</label><input type="url" name="cover_image"></div>
                <div class="field-wrap"><label data-i18n="lbl_spine_color">3D Rəf Rəngi</label><input type="color" name="cover_color" value="#253024" style="height:38px; padding:2px;"></div>
                <div class="field-wrap"><label data-i18n="lbl_pages">Səhifə Sayı</label><input type="number" name="pages" value="300"></div>
                <div class="field-wrap"><label data-i18n="lbl_desc">Qısa Təsvir</label><textarea name="description" rows="3"></textarea></div>
                <button type="submit" class="btn-pine" style="width:100%; justify-content:center;" data-i18n="btn_save_book">+ KİTABI ƏLAVƏ ET</button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="bookDetailModal">
        <div class="modal-card" style="text-align:center;">
            <button class="modal-x" onclick="closeModal('bookDetailModal')">×</button>
            <div id="bookDetailContent"></div>
        </div>
    </div>

    <script src="js/app.js"></script>
</body>
</html>
