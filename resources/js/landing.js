import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/*
 * Tujuan gerak (semua sekali jalan, tanpa loop, tiap tween di bawah 0,8 detik):
 * - hero muncul berurutan agar mata membaca judul dulu, lalu penjelasan, lalu aksi;
 * - bar memanjang dari kiri karena panjangnya adalah datanya (skor dan bobot);
 * - skor di hero menghitung naik sekali;
 * - bagian lain muncul saat digulir agar urutan baca terjaga.
 * Tanpa JS atau dengan prefers-reduced-motion, semuanya tampil apa adanya.
 */
const gerakKurang = window.matchMedia('(prefers-reduced-motion: reduce)');

if (!gerakKurang.matches) {
    gsap.from('[data-hero]', {
        opacity: 0,
        y: 18,
        duration: 0.55,
        ease: 'power2.out',
        stagger: { amount: 0.25 },
        clearProps: 'opacity,transform',
    });

    document.querySelectorAll('[data-skor]').forEach((el) => {
        const akhir = Number(el.dataset.skor);
        const o = { n: 0 };
        gsap.to(o, {
            n: akhir,
            duration: 0.7,
            delay: 0.3,
            ease: 'power1.out',
            onUpdate: () => { el.textContent = o.n.toLocaleString('id-ID', { minimumFractionDigits: 3, maximumFractionDigits: 3 }); },
            onComplete: () => { el.textContent = akhir.toLocaleString('id-ID', { minimumFractionDigits: 3, maximumFractionDigits: 3 }); },
        });
    });

    document.querySelectorAll('[data-fill-group]').forEach((grup) => {
        gsap.from(grup.querySelectorAll('[data-fill]'), {
            scaleX: 0,
            transformOrigin: 'left center',
            duration: 0.6,
            ease: 'power2.out',
            stagger: { amount: 0.2 },
            clearProps: 'transform',
            scrollTrigger: { trigger: grup, start: 'top 88%', once: true },
        });
    });

    document.querySelectorAll('[data-scroll]').forEach((el) => {
        gsap.from(el, {
            opacity: 0,
            y: 20,
            duration: 0.6,
            ease: 'power2.out',
            clearProps: 'opacity,transform',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });
}

/* Penanda bagian aktif di navbar: tidak beranimasi, jadi berlaku juga saat gerak dikurangi. */
const navSpy = document.querySelector('[data-spy]');
if (navSpy && 'IntersectionObserver' in window) {
    const tautan = [...navSpy.querySelectorAll('a[href^="#"]')];
    const bagian = tautan.map((a) => document.querySelector(a.getAttribute('href'))).filter(Boolean);

    const tandai = () => {
        // Bagian aktif = yang paling akhir melewati garis 35% tinggi layar.
        const garis = window.innerHeight * 0.35;
        let aktif = null;
        bagian.forEach((el) => { if (el.getBoundingClientRect().top <= garis) aktif = el.id; });
        tautan.forEach((a) => {
            if (a.getAttribute('href') === '#' + aktif) a.setAttribute('aria-current', 'location');
            else a.removeAttribute('aria-current');
        });
    };
    let menunggu = false;
    window.addEventListener('scroll', () => {
        if (menunggu) return;
        menunggu = true;
        requestAnimationFrame(() => { tandai(); menunggu = false; });
    }, { passive: true });
    tandai();
}
