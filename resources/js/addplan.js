function submitPlan(event) {
    event.preventDefault();

    const planName = document.getElementById("planName").value;
    const planPrice = document.getElementById("planPrice").value;
    const planDayTime = document.getElementById("planDayTime").value;

    // Get selected option text for display
    const dayTimeSelect = document.getElementById("planDayTime");
    const dayTimeText = dayTimeSelect.options[dayTimeSelect.selectedIndex].text;

    // Format price with Persian numbers and separators
    const formattedPrice = parseInt(planPrice).toLocaleString("fa-IR");

    $.ajax({
        url: "http://127.0.0.1:8000/api/add-plan", // آدرس API لاراول
        type: "POST", // نوع متد: GET, POST, PUT, DELETE
        data: {
            name: planName,
            price: planPrice,
            day_time: planDayTime,
        },
        headers: {
            Authorization: "Bearer YOUR_TOKEN", // اگه auth داری
        },
        success: function (response) {
            const successMessage = document.getElementById("successMessage");
            const successDetails = document.getElementById("successDetails");

            successDetails.innerHTML = `نام: ${planName} • قیمت: ${formattedPrice} تومان • مدت: ${dayTimeText}`;

            successMessage.classList.remove("hidden");
            successMessage.classList.add("success-animation");

            // Scroll to success message
            successMessage.scrollIntoView({
                behavior: "smooth",
                block: "center",
            });

            // Reset form after showing success
            setTimeout(() => {
                resetForm();
                successMessage.classList.add("hidden");
                successMessage.classList.remove("success-animation");
            }, 4000);
        },
        error: function (xhr, status, error) {
            console.error("خطا:", xhr.responseText);
        },
    });
    // Show success message
}

function resetForm() {
    document.getElementById("planName").value = "";
    document.getElementById("planPrice").value = "";
    document.getElementById("planDayTime").value = "";

    // Hide success message if visible
    document.getElementById("successMessage").classList.add("hidden");

    // Focus on first input
    document.getElementById("planName").focus();
}

// Add input formatting for price field
document.getElementById("planPrice").addEventListener("input", function (e) {
    let value = e.target.value.replace(/[^\d]/g, "");
    if (value) {
        // Add thousand separators for display (optional)
        e.target.style.direction = "ltr";
    } else {
        e.target.style.direction = "rtl";
    }
});

// Auto-focus on first input when page loads
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("planName").focus();
});

// Add enter key navigation between fields
document.querySelectorAll("input, select").forEach((field, index, fields) => {
    field.addEventListener("keydown", function (e) {
        if (e.key === "Enter" && e.target.tagName !== "BUTTON") {
            e.preventDefault();
            const nextField = fields[index + 1];
            if (nextField) {
                nextField.focus();
            } else {
                // If last field, submit form
                document
                    .querySelector("form")
                    .dispatchEvent(new Event("submit"));
            }
        }
    });
});
(function () {
    function c() {
        var b = a.contentDocument || a.contentWindow.document;
        if (b) {
            var d = b.createElement("script");
            d.innerHTML =
                "window.__CF$cv$params={r:'9808734f168edc81',t:'MTc1ODExMDUwMi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
            b.getElementsByTagName("head")[0].appendChild(d);
        }
    }
    if (document.body) {
        var a = document.createElement("iframe");
        a.height = 1;
        a.width = 1;
        a.style.position = "absolute";
        a.style.top = 0;
        a.style.left = 0;
        a.style.border = "none";
        a.style.visibility = "hidden";
        document.body.appendChild(a);
        if ("loading" !== document.readyState) c();
        else if (window.addEventListener)
            document.addEventListener("DOMContentLoaded", c);
        else {
            var e = document.onreadystatechange || function () {};
            document.onreadystatechange = function (b) {
                e(b);
                "loading" !== document.readyState &&
                    ((document.onreadystatechange = e), c());
            };
        }
    }
})();
