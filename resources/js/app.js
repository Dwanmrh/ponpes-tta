/**
 * Interaksi kecil untuk halaman publik pesantren:
 * menu ponsel, tombol kembali ke atas, animasi muncul,
 * penanda menu aktif, salin nomor rekening, dan bagikan tautan.
 */

const tombolMenu = document.querySelector('[data-tombol-menu]');
const menu = document.getElementById('menu-utama');

if (tombolMenu && menu) {
    const aturMenu = (buka) => {
        menu.toggleAttribute('data-buka', buka);
        tombolMenu.setAttribute('aria-expanded', String(buka));
    };

    tombolMenu.addEventListener('click', () => aturMenu(!menu.hasAttribute('data-buka')));
    menu.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            aturMenu(false);
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            aturMenu(false);
        }
    });
}

const tombolAtas = document.querySelector('[data-tombol-atas]');

if (tombolAtas) {
    const perbarui = () => tombolAtas.toggleAttribute('data-tampak', window.scrollY > 600);

    window.addEventListener('scroll', perbarui, { passive: true });
    tombolAtas.addEventListener('click', () => window.scrollTo({ top: 0 }));
    perbarui();
}

const elemenMuncul = document.querySelectorAll('[data-muncul]');

if ('IntersectionObserver' in window) {
    const pengamat = new IntersectionObserver((entri) => {
        entri.forEach((item) => {
            if (item.isIntersecting) {
                item.target.classList.add('tampak');
                pengamat.unobserve(item.target);
            }
        });
    }, { rootMargin: '0px 0px -8% 0px' });

    elemenMuncul.forEach((elemen) => pengamat.observe(elemen));

    const tautanMenu = document.querySelectorAll('[data-menu]');

    if (tautanMenu.length) {
        const pengamatBagian = new IntersectionObserver((entri) => {
            entri.forEach((item) => {
                if (item.isIntersecting) {
                    tautanMenu.forEach((tautan) => {
                        tautan.toggleAttribute('aria-current', tautan.dataset.menu === item.target.id);
                    });
                }
            });
        }, { rootMargin: '-45% 0px -50% 0px' });

        tautanMenu.forEach((tautan) => {
            const bagian = document.getElementById(tautan.dataset.menu);

            if (bagian) {
                pengamatBagian.observe(bagian);
            }
        });
    }
} else {
    elemenMuncul.forEach((elemen) => elemen.classList.add('tampak'));
}

const pesanBagikan = document.querySelector('[data-pesan-bagikan]');

const tampilkanPesan = (teks) => {
    if (!pesanBagikan) {
        return;
    }

    pesanBagikan.textContent = teks;
    pesanBagikan.classList.remove('hidden');
    clearTimeout(pesanBagikan.timer);
    pesanBagikan.timer = setTimeout(() => pesanBagikan.classList.add('hidden'), 3000);
};

document.querySelectorAll('[data-salin]').forEach((tombol) => {
    tombol.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(tombol.dataset.salin);
            tombol.textContent = 'Tersalin';
            setTimeout(() => (tombol.textContent = 'Salin'), 2000);
        } catch {
            tombol.textContent = 'Gagal';
        }
    });
});

document.querySelectorAll('[data-bagikan]').forEach((tombol) => {
    tombol.addEventListener('click', async () => {
        const data = { title: tombol.dataset.judul, text: tombol.dataset.teks, url: tombol.dataset.tautan };

        if (navigator.share) {
            try {
                await navigator.share(data);
            } catch {
                // Pengguna menutup jendela bagikan, tidak perlu ditangani.
            }

            return;
        }

        try {
            await navigator.clipboard.writeText(`${data.text} ${data.url}`);
            tampilkanPesan('Tautan tersalin, tinggal tempel di WhatsApp.');
        } catch {
            tampilkanPesan(data.url);
        }
    });
});
