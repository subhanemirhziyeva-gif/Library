(function () {
  var csrf = document.querySelector('meta[name="csrf-token"]');
  var baseEl = document.querySelector('meta[name="base-url"]');
  var token = csrf ? csrf.content : '';
  var base = baseEl ? baseEl.content.replace(/\/$/, '') : '';
  var loggedIn = document.body.getAttribute('data-auth') === '1';

  function post(path, data) {
    var fd = new FormData();
    fd.append('_token', token);
    Object.keys(data || {}).forEach(function (k) { if (data[k] != null) fd.append(k, data[k]); });
    return fetch(base + path, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .catch(function () {});
  }
  function live(book) {
    return fetch(base + '/oxu/say' + (book ? '?book=' + book : ''), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); });
  }

  /* ---- Kitab səhifəsi: taymer ilə bağlı "indi oxuyanlar" ---- */
  var reader = document.getElementById('reader');
  if (reader) {
    var m = location.pathname.match(/\/kitablar\/(\d+)/);
    var bookId = m ? m[1] : null;
    var panel = reader.querySelector('.reader-panel');
    var line = document.createElement('p');
    line.className = 'muted presence';
    line.setAttribute('role', 'status');
    panel.appendChild(line);

    var active = false;
    var refresh = function () {
      live(bookId).then(function (d) {
        var t = d.total ? 'Hazırda ' + d.total + ' nəfər oxuyur' : 'Hazırda heç kim oxumur. İlk sən ol.';
        if (d.total && bookId && d.same_book) t += ' (' + d.same_book + ' nəfər bu kitabı)';
        line.textContent = t;
      }).catch(function () {});
    };
    var minsLeft = function () {
      var p = (document.getElementById('time').textContent || '0:0').split(':');
      return Math.max(1, Math.ceil((parseInt(p[0], 10) * 60 + parseInt(p[1], 10)) / 60));
    };
    refresh();
    setInterval(refresh, 20000);

    if (loggedIn) {
      document.getElementById('t-start').addEventListener('click', function () {
        active = true;
        post('/oxu/basla', { minutes: minsLeft(), book_id: bookId }).then(refresh);
      });
      ['t-pause', 't-reset'].forEach(function (id) {
        document.getElementById(id).addEventListener('click', function () {
          active = false;
          post('/oxu/bitir').then(refresh);
        });
      });
      window.addEventListener('pagehide', function () {
        if (!active || !navigator.sendBeacon) return;
        var fd = new FormData();
        fd.append('_token', token);
        navigator.sendBeacon(base + '/oxu/bitir', fd);
      });
    }
  }

  /* ---- Birgə oxu səhifəsi ---- */
  var list = document.getElementById('live-list');
  var count = document.getElementById('live-count');
  if (list && count) {
    var draw = function () {
      live().then(function (d) {
        count.textContent = d.total ? d.total + ' nəfər indi oxuyur.' : 'İndi heç kim oxumur.';
        list.innerHTML = '';
        d.readers.forEach(function (r) {
          var li = document.createElement('li');
          li.textContent = r.name + (r.book ? ' · ' + r.book : '') + ' · ' + r.left + ' dəq qalıb';
          list.appendChild(li);
        });
      }).catch(function () { count.textContent = 'Məlumat yüklənmədi.'; });
    };
    draw();
    setInterval(draw, 20000);
  }
})();
