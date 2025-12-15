/**
 * Custom JavaScript
 * /assets/js/custom.js
 */

document.addEventListener("DOMContentLoaded", function () {
  // ===== Scroll to Top Button =====
  const scrollTopBtn = document.getElementById("scrollTopBtn");

  if (scrollTopBtn) {
    // Show/hide button based on scroll position
    window.addEventListener("scroll", function () {
      if (window.pageYOffset > 300) {
        scrollTopBtn.classList.add("show");
      } else {
        scrollTopBtn.classList.remove("show");
      }
    });

    // Smooth scroll to top on click
    scrollTopBtn.addEventListener("click", function () {
      window.scrollTo({
        top: 0,
        behavior: "smooth",
      });
    });
  }

  // ===== Navbar Scroll Effect =====
  const navbar = document.querySelector(".navbar");

  window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });

  // ===== Form Validation =====
  const forms = document.querySelectorAll(".needs-validation");

  Array.from(forms).forEach(function (form) {
    form.addEventListener(
      "submit",
      function (event) {
        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add("was-validated");
      },
      false
    );
  });

  // ===== Smooth Scroll for Anchor Links =====
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      const href = this.getAttribute("href");
      if (href !== "#" && href !== "#!") {
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: "smooth",
            block: "start",
          });
        }
      }
    });
  });

  // ===== Auto-hide Alerts =====
  const alerts = document.querySelectorAll(".alert-dismissible");
  alerts.forEach(function (alert) {
    setTimeout(function () {
      const bsAlert = new bootstrap.Alert(alert);
      bsAlert.close();
    }, 5000);
  });

  // ===== Image Lazy Loading Fallback =====
  const images = document.querySelectorAll("img[data-src]");

  const imageObserver = new IntersectionObserver(function (entries, observer) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        img.removeAttribute("data-src");
        imageObserver.unobserve(img);
      }
    });
  });

  images.forEach(function (img) {
    imageObserver.observe(img);
  });

  // ===== Character Counter for Textareas =====
  const textareas = document.querySelectorAll("textarea[data-max-length]");

  textareas.forEach(function (textarea) {
    const maxLength = textarea.getAttribute("data-max-length");
    const counter = document.createElement("small");
    counter.className = "text-muted d-block mt-1";
    textarea.parentNode.appendChild(counter);

    function updateCounter() {
      const remaining = maxLength - textarea.value.length;
      counter.textContent = `${remaining} characters remaining`;

      if (remaining < 50) {
        counter.classList.add("text-warning");
      } else {
        counter.classList.remove("text-warning");
      }
    }

    updateCounter();
    textarea.addEventListener("input", updateCounter);
  });

  // ===== File Upload Preview =====
  const fileInputs = document.querySelectorAll(
    'input[type="file"][data-preview]'
  );

  fileInputs.forEach(function (input) {
    input.addEventListener("change", function (e) {
      const previewId = this.getAttribute("data-preview");
      const preview = document.getElementById(previewId);

      if (preview && this.files && this.files[0]) {
        const reader = new FileReader();

        reader.onload = function (e) {
          if (preview.tagName === "IMG") {
            preview.src = e.target.result;
            preview.style.display = "block";
          }
        };

        reader.readAsDataURL(this.files[0]);
      }
    });
  });

  // ===== Tooltip Initialization =====
  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // ===== Popover Initialization =====
  const popoverTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="popover"]')
  );
  popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
  });

  // ===== Confirm Delete Actions =====
  const deleteButtons = document.querySelectorAll("[data-confirm-delete]");

  deleteButtons.forEach(function (button) {
    button.addEventListener("click", function (e) {
      const message =
        this.getAttribute("data-confirm-delete") ||
        "Are you sure you want to delete this item?";
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });

  // ===== Dynamic Slug Generation =====
  const titleInput = document.querySelector(
    'input[name="judul"], input[name="nama_layanan"], input[name="posisi"]'
  );
  const slugInput = document.querySelector('input[name="slug"]');

  if (titleInput && slugInput) {
    titleInput.addEventListener("input", function () {
      const slug = createSlug(this.value);
      slugInput.value = slug;
    });
  }

  function createSlug(text) {
    return text
      .toLowerCase()
      .replace(/[^\w\s-]/g, "")
      .replace(/\s+/g, "-")
      .replace(/--+/g, "-")
      .trim();
  }

  // ===== AJAX Form Submission (if needed) =====
  const ajaxForms = document.querySelectorAll(".ajax-form");

  ajaxForms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(form);
      const submitBtn = form.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerHTML;

      submitBtn.disabled = true;
      submitBtn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

      fetch(form.action, {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showAlert("success", data.message);
            if (data.redirect) {
              setTimeout(() => {
                window.location.href = data.redirect;
              }, 1500);
            }
          } else {
            showAlert("danger", data.message);
          }
        })
        .catch((error) => {
          showAlert("danger", "An error occurred. Please try again.");
        })
        .finally(() => {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
        });
    });
  });

  function showAlert(type, message) {
    const alertDiv = document.createElement("div");
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

    const container = document.querySelector(".container");
    if (container) {
      container.insertBefore(alertDiv, container.firstChild);

      setTimeout(() => {
        alertDiv.remove();
      }, 5000);
    }
  }

  // ===== Data Tables Enhancement (if needed) =====
  const dataTables = document.querySelectorAll(".data-table");

  dataTables.forEach(function (table) {
    // Add search functionality
    const searchInput = document.createElement("input");
    searchInput.type = "text";
    searchInput.className = "form-control mb-3";
    searchInput.placeholder = "Search...";

    table.parentNode.insertBefore(searchInput, table);

    searchInput.addEventListener("input", function () {
      const searchTerm = this.value.toLowerCase();
      const rows = table.querySelectorAll("tbody tr");

      rows.forEach(function (row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? "" : "none";
      });
    });
  });

  // ===== Mobile Menu Enhancement =====
  const navbarToggler = document.querySelector(".navbar-toggler");
  const navbarCollapse = document.querySelector(".navbar-collapse");

  if (navbarToggler && navbarCollapse) {
    document.addEventListener("click", function (e) {
      if (
        !navbarToggler.contains(e.target) &&
        !navbarCollapse.contains(e.target)
      ) {
        if (navbarCollapse.classList.contains("show")) {
          navbarToggler.click();
        }
      }
    });
  }
});

// ===== Utility Functions =====
function formatCurrency(amount) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  }).format(amount);
}

function formatDate(dateString) {
  const options = { year: "numeric", month: "long", day: "numeric" };
  return new Date(dateString).toLocaleDateString("id-ID", options);
}

function copyToClipboard(text) {
  navigator.clipboard.writeText(text).then(function () {
    showToast("Copied to clipboard!");
  });
}

function showToast(message, duration = 3000) {
  const toast = document.createElement("div");
  toast.className = "toast-notification";
  toast.textContent = message;
  toast.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #333;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 5px;
        z-index: 10000;
        animation: slideInUp 0.3s ease;
    `;

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.style.animation = "slideOutDown 0.3s ease";
    setTimeout(() => toast.remove(), 300);
  }, duration);
}
