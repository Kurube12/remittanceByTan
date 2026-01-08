console.log("JS loaded");
const form = document.getElementById("remittanceForm");
const remittanceList = document.getElementById("remittanceList");
const logoutBtn = document.getElementById("logoutBtn");
const adminName = document.getElementById("adminName");
const totalCash = document.getElementById("totalCash");
const cashInTotal = document.getElementById("cashInTotal");
const cashOutTotal = document.getElementById("cashOutTotal");

// Check if user is logged in and is admin
fetch("php/check_session.php")
    .then(res => res.json())
    .then(data => {
        if (!data.logged_in) {
            window.location.href = "index.html";
        } else {
            if (adminName) {
                adminName.textContent = "Admin: " + data.name;
            }
        }
    })
    .catch(err => {
        console.error("Session check error:", err);
        window.location.href = "index.html";
    });

// Logout functionality
if (logoutBtn) {
    logoutBtn.addEventListener("click", function() {
        window.location.href = "php/logout.php";
    });
}

// Load total cash
function loadTotal() {
    fetch("php/get_total_cash.php")
        .then(res => res.json())
        .then(data => {
            console.log("Main page - total cash data:", data);
            if (data && data.error) {
                console.error("Error from server:", data.error);
            } else if (data) {
                if (totalCash) {
                    totalCash.textContent = "₱" + parseFloat(data.total).toFixed(2);
                }
                if (cashInTotal) {
                    cashInTotal.textContent = "₱" + parseFloat(data.cash_in).toFixed(2);
                }
                if (cashOutTotal) {
                    cashOutTotal.textContent = "₱" + parseFloat(data.cash_out).toFixed(2);
                }
            }
        })
        .catch(err => console.error("Error loading total:", err));
}

// Load remittance records from database
function loadRemittances() {
    fetch("php/get_remittance.php")
        .then(res => res.json())
        .then(data => {
            console.log("Loaded remittances:", data);
            remittanceList.innerHTML = "";
            
            if (data.length === 0) {
                remittanceList.innerHTML = "<tr><td colspan='8' style='text-align: center; padding: 20px;'>No records yet</td></tr>";
                return;
            }
            
            // Reverse to show oldest first for running total calculation
            const reversed = [...data].reverse();
            let runningTotal = 0;
            
            reversed.forEach(record => {
                runningTotal += parseFloat(record.amount);
                const tr = document.createElement("tr");
                
                // Create QR code URL to transaction view page
                const qrData = `${window.location.origin}${window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/'))}/transaction_view.html?type=remittance&id=${record.id}`;
                const qrId = 'qr-remit-' + record.id;
                
                tr.innerHTML = `
                    <td style="padding: 10px; border: 1px solid #ddd;">${record.id}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${record.name}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; color: green; font-weight: bold;">+₱${parseFloat(record.amount).toFixed(2)}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${record.description}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold; background: #ecf0f1;">₱${parseFloat(record.balance_after).toFixed(2)}</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">${record.created_at}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;"><div id="${qrId}" class="qr-clickable" style="display: inline-block;"></div></td>
                `;
                remittanceList.insertBefore(tr, remittanceList.firstChild);
                
                // Generate QR code after DOM insertion
                setTimeout(() => {
                    const qrElement = document.getElementById(qrId);
                    new QRCode(qrElement, {
                        text: qrData,
                        width: 80,
                        height: 80
                    });
                    // Make QR code clickable
                    qrElement.addEventListener('click', function() {
                        openQRModal(qrData);
                    });
                }, 10);
            });
        })
        .catch(err => console.error("Error loading remittances:", err));
}

// Add new remittance record
form.addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(form);

    fetch("php/add_remittance.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        console.log("PHP response:", data);
        if (data.success) {
            form.reset();
            loadRemittances();  // reload remittance list
            loadTotal();  // reload total
            alert("Transaction added successfully!");
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => console.error("Fetch error:", err));
});

// Load remittances when page loads
loadRemittances();
loadTotal();

// Auto refresh total every 5 seconds
setInterval(loadTotal, 5000);

