import { gsap } from 'gsap';
import { Flip } from 'gsap/Flip';

gsap.registerPlugin(Flip);

const gerakKurang = window.matchMedia('(prefers-reduced-motion: reduce)');
const boleh = () => !gerakKurang.matches;

/* Semua animasi di bawah 0,8 detik. Tanpa JS atau dengan gerak dikurangi,
   konten tampil apa adanya. */

function muatHalaman() {
    if (!boleh()) return;

    const blok = document.querySelectorAll('[data-reveal]');
    if (blok.length) {
        gsap.from(blok, {
            opacity: 0,
            y: 14,
            duration: 0.5,
            ease: 'power2.out',
            stagger: { amount: 0.2 },
            clearProps: 'opacity,transform',
        });
    }

    angkaNaik(document);
    barMemanjang(document);
}

function angkaNaik(root) {
    if (!boleh()) return;
    root.querySelectorAll('[data-count]').forEach((el) => {
        const akhir = Number(el.dataset.count);
        if (!Number.isFinite(akhir)) return;
        const nilai = { n: 0 };
        gsap.to(nilai, {
            n: akhir,
            duration: 0.7,
            ease: 'power1.out',
            onUpdate: () => { el.textContent = Math.round(nilai.n).toLocaleString('id-ID'); },
            onComplete: () => { el.textContent = akhir.toLocaleString('id-ID'); },
        });
    });
}

function barMemanjang(root) {
    if (!boleh()) return;
    const bar = root.querySelectorAll('[data-bar]');
    if (!bar.length) return;
    gsap.from(bar, {
        scaleX: 0,
        duration: 0.6,
        ease: 'power2.out',
        stagger: { amount: 0.2 },
        delay: 0.15,
        clearProps: 'transform',
    });
}

/* Filter kategori: ambil halaman baru lewat fetch, lalu pindahkan baris
   peringkat dengan Flip. Kalau gagal atau gerak dikurangi, pakai tautan biasa. */
function filterKategori() {
    const nav = document.querySelector('[data-filter]');
    const hasil = document.querySelector('#hasil');
    if (!nav || !hasil) return;

    async function ganti(url, dorong) {
        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(res.status);
            const dok = new DOMParser().parseFromString(await res.text(), 'text/html');
            const hasilBaru = dok.querySelector('#hasil');
            const navBaru = dok.querySelector('[data-filter]');
            if (!hasilBaru || !navBaru) throw new Error('struktur');

            const state = Flip.getState('#hasil [data-flip-id]');
            hasil.innerHTML = hasilBaru.innerHTML;
            nav.innerHTML = navBaru.innerHTML;
            if (dorong) history.pushState({}, '', url);
            document.title = dok.title;

            Flip.from(state, {
                targets: '#hasil [data-flip-id]',
                duration: 0.6,
                ease: 'power2.inOut',
                onEnter: (els) => gsap.fromTo(els, { opacity: 0 }, { opacity: 1, duration: 0.4 }),
            });
            barMemanjang(hasil);
        } catch {
            window.location.href = url;
        }
    }

    nav.addEventListener('click', (e) => {
        const a = e.target.closest('a');
        if (!a || !boleh() || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
        e.preventDefault();
        ganti(a.href, true);
    });

    window.addEventListener('popstate', () => ganti(window.location.href, false));
}

/* Menu navigasi di layar kecil */
function menuSeluler() {
    const tombol = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');
    if (!tombol || !panel) return;

    const tutup = (fokus) => {
        tombol.setAttribute('aria-expanded', 'false');
        panel.classList.add('hidden');
        if (fokus) tombol.focus();
    };
    tombol.addEventListener('click', () => {
        const buka = tombol.getAttribute('aria-expanded') !== 'true';
        tombol.setAttribute('aria-expanded', String(buka));
        panel.classList.toggle('hidden', !buka);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && tombol.getAttribute('aria-expanded') === 'true') tutup(true);
    });
}

/* Konfirmasi hapus */
document.addEventListener('submit', (e) => {
    const pesan = e.target.dataset?.confirm;
    if (pesan && !window.confirm(pesan)) e.preventDefault();
});

/* Popup ubah data: tautan "Ubah" membuka <dialog> di halaman yang sama.
   Tanpa JS, tautan tetap membuka halaman ubah biasa. Escape menutup, fokus kembali ke tombol. */
function bukaDialog(d) {
    if (d.open) return;
    d.showModal();
    d.querySelector('input:not([type=hidden]), select')?.focus();
    if (boleh()) {
        gsap.fromTo(d, { opacity: 0, y: 12, scale: 0.98 }, { opacity: 1, y: 0, scale: 1, duration: 0.25, ease: 'power2.out', clearProps: 'opacity,transform' });
    }
}

function dialogUbah() {
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[data-dialog]');
        if (a && !(e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0)) {
            const d = document.getElementById(a.dataset.dialog);
            if (d && typeof d.showModal === 'function') {
                e.preventDefault();
                bukaDialog(d);
            }
            return;
        }
        if (e.target.closest('[data-tutup]')) {
            e.target.closest('dialog')?.close();
            return;
        }
        if (e.target instanceof HTMLDialogElement && e.target.open) e.target.close(); // klik di luar kotak
    });
    // Kalau simpan gagal validasi, popup yang sama dibuka lagi dengan pesan galatnya.
    document.querySelectorAll('dialog[data-buka]').forEach(bukaDialog);
}

menuSeluler();
dialogUbah();
filterKategori();
muatHalaman();
