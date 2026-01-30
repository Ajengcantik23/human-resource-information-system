<script>
document.addEventListener('DOMContentLoaded', function () {
    // =====================
    // HANDLE DETAIL PEGAWAI
    // =====================
    const detailButtons = document.querySelectorAll(".btn-detail");

    const fields = {
        nama: document.getElementById("detail-nama"),
        nip: document.getElementById("detail-nip"),
        jabatan: document.getElementById("detail-jabatan"),
        pangkat: document.getElementById("detail-pangkat"),
        golongan: document.getElementById("detail-golongan"),
        unitKerja: document.getElementById("detail-unit-kerja"),
        tempatLahir: document.getElementById("detail-tempat-lahir"),
        tanggalLahir: document.getElementById("detail-tanggal-lahir"),
        tmtGaji: document.getElementById("detail-tmt-gaji"),
    };

    detailButtons.forEach(btn => {
        btn.addEventListener("click", function () {

            fields.nama.innerText = this.dataset.nama ?? '-';
            fields.nip.innerText = this.dataset.nip ?? '-';
            fields.jabatan.innerText = this.dataset.jabatan ?? '-';
            fields.pangkat.innerText = this.dataset.pangkat ?? '-';
            fields.golongan.innerText = this.dataset.golongan ?? '-';
            fields.unitKerja.innerText = this.dataset.unitKerja ?? '-';
            fields.tempatLahir.innerText = this.dataset.tempatLahir ?? '-';
            fields.tanggalLahir.innerText = this.dataset.tanggalLahir ?? '-';
            fields.tmtGaji.innerText = this.dataset.tmtGaji ?? '-';

        });
    });

});
</script>
