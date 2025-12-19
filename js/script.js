// Smooth scroll untuk navigasi
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      });
    }
  });
});

// Konfirmasi sebelum menghapus
document.querySelectorAll(".btn-delete").forEach((button) => {
  button.addEventListener("click", function (e) {
    if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
      e.preventDefault();
    }
  });
});

// Validasi form
const forms = document.querySelectorAll(".form-input");
forms.forEach((form) => {
  form.addEventListener("submit", function (e) {
    const requiredFields = form.querySelectorAll("[required]");
    let isValid = true;

    requiredFields.forEach((field) => {
      if (!field.value.trim()) {
        isValid = false;
        field.style.borderColor = "#dc3545";
      } else {
        field.style.borderColor = "#e9ecef";
      }
    });

    if (!isValid) {
      e.preventDefault();
      alert("Mohon lengkapi semua field yang wajib diisi!");
    }
  });
});

// Auto-hide alert setelah 5 detik
const alerts = document.querySelectorAll(".alert");
alerts.forEach((alert) => {
  setTimeout(() => {
    alert.style.transition = "opacity 0.5s";
    alert.style.opacity = "0";
    setTimeout(() => alert.remove(), 500);
  }, 5000);
});

// Format input harga dengan titik ribuan
const hargaInput = document.querySelector("#harga");
if (hargaInput) {
  hargaInput.addEventListener("blur", function () {
    if (this.value) {
      const value = parseInt(this.value.replace(/\D/g, ""));
      this.value = value;
    }
  });
}

// Preview untuk upload gambar (jika nanti ditambahkan fitur upload)
function previewImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function (e) {
      const preview = document.getElementById("preview");
      if (preview) {
        preview.src = e.target.result;
        preview.style.display = "block";
      }
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// Loading animation untuk form submit
forms.forEach((form) => {
  form.addEventListener("submit", function () {
    const submitBtn = form.querySelector('button[type="submit"]');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = "⏳ Menyimpan...";
    }
  });
});

// Table search functionality (untuk pengembangan lebih lanjut)
function searchTable() {
  const input = document.getElementById("searchInput");
  const filter = input.value.toUpperCase();
  const table = document.querySelector(".data-table");
  const tr = table.getElementsByTagName("tr");

  for (let i = 1; i < tr.length; i++) {
    let found = false;
    const td = tr[i].getElementsByTagName("td");

    for (let j = 0; j < td.length; j++) {
      if (td[j]) {
        const txtValue = td[j].textContent || td[j].innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          found = true;
          break;
        }
      }
    }

    tr[i].style.display = found ? "" : "none";
  }
}

console.log("📚 Kids Story Library");
