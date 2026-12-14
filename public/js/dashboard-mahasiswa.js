(() => {
    let kalender = document.getElementById('kalender');
    const bulanGrafik = document.querySelector('[data-bulan-grafik]');
    const halamanRiwayat = document.querySelectorAll('[data-halaman-riwayat] a');
    const cache = new Map();
    let navigasi = 0;

    function ambilKalender(href) {
        if (!cache.has(href)) {
            const url = new URL(href);
            url.searchParams.set('bagian', 'kalender');
            url.hash = '';

            const permintaan = fetch(url)
                .then(async (respons) => {
                    if (!respons.ok || respons.redirected) {
                        throw new Error('Permintaan kalender gagal');
                    }

                    const halaman = new DOMParser().parseFromString(await respons.text(), 'text/html');
                    const panel = halaman.querySelector('#kalender[data-bulan]');
                    if (panel?.dataset.bulan !== url.searchParams.get('bulan')) {
                        throw new Error('Respons kalender tidak sesuai');
                    }

                    return panel;
                })
                .catch((galat) => {
                    if (cache.get(href) === permintaan) {
                        cache.delete(href);
                    }
                    throw galat;
                });

            cache.set(href, permintaan);
        }

        return cache.get(href);
    }

    function siapkanBulanSekitar() {
        const tautan = Array.from(kalender.querySelectorAll('[data-pindah-bulan]'), (link) => link.href);
        const alamatSaatIni = new URL(tautan[0]);
        alamatSaatIni.searchParams.set('bulan', kalender.dataset.bulan);

        cache.set(alamatSaatIni.href, Promise.resolve(kalender.cloneNode(true)));
        for (const href of cache.keys()) {
            if (href !== alamatSaatIni.href && !tautan.includes(href)) {
                cache.delete(href);
            }
        }
        for (const href of tautan) {
            ambilKalender(href).catch(() => {});
        }
    }

    async function pindahBulan(event, link) {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();

        const permintaan = ++navigasi;
        const pesan = kalender.querySelector('[data-galat-kalender]');
        pesan.hidden = true;
        kalender.setAttribute('aria-busy', 'true');

        try {
            const panel = await ambilKalender(link.href);
            if (permintaan !== navigasi) {
                return;
            }

            const arah = link.dataset.pindahBulan;
            const pindahkanFokus = document.activeElement === link;
            const baru = panel.cloneNode(true);
            baru.removeAttribute('aria-busy');
            bulanGrafik.value = baru.dataset.bulan;

            const alamat = new URL(link.href);
            const halaman = new URL(location.href).searchParams.get('page');
            if (halaman !== null) {
                alamat.searchParams.set('page', halaman);
            }
            for (const anchor of halamanRiwayat) {
                const url = new URL(anchor.href);
                url.searchParams.set('bulan', baru.dataset.bulan);
                anchor.href = url.href;
            }
            history.replaceState(history.state, '', alamat);

            kalender.replaceWith(baru);
            kalender = baru;
            aktifkanKalender();
            if (pindahkanFokus) {
                kalender.querySelector(`[data-pindah-bulan="${arah}"]`).focus({ preventScroll: true });
            }
            siapkanBulanSekitar();
        } catch {
            if (permintaan === navigasi) {
                pesan.textContent = 'Kalender belum bisa dimuat. Coba pilih bulan lagi.';
                pesan.hidden = false;
            }
        } finally {
            if (permintaan === navigasi) {
                kalender.removeAttribute('aria-busy');
            }
        }
    }

    function aktifkanKalender() {
        kalender.querySelectorAll('[data-pindah-bulan]').forEach((link) => {
            link.addEventListener('click', (event) => pindahBulan(event, link));
        });

        kalender.querySelectorAll('[data-dialog-akses]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                document.getElementById(tombol.dataset.dialogAkses).showModal();
            });
        });

        kalender.querySelectorAll('.aktivitas-dialog').forEach((dialog) => {
            const daftar = dialog.querySelector('[data-daftar-akses]');
            const panel = dialog.querySelector('[data-panel-rincian]');
            const isi = panel.querySelector('[data-isi-rincian]');
            const kembali = panel.querySelector('[data-kembali-akses]');
            let tombolRincian;

            daftar.querySelectorAll('[data-buka-rincian]').forEach((tombol) => {
                tombol.addEventListener('click', () => {
                    const template = tombol.closest('li').querySelector('template');
                    tombolRincian = tombol;
                    isi.replaceChildren(template.content.cloneNode(true));
                    daftar.hidden = true;
                    panel.hidden = false;
                    dialog.scrollTop = 0;
                    kembali.focus();
                });
            });

            function tampilkanDaftar() {
                panel.hidden = true;
                daftar.hidden = false;
                isi.replaceChildren();
            }

            kembali.addEventListener('click', () => {
                tampilkanDaftar();
                tombolRincian.focus();
            });
            dialog.addEventListener('close', tampilkanDaftar);
        });
    }

    aktifkanKalender();
    siapkanBulanSekitar();
})();
