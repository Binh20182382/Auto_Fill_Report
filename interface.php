<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">  
<title>DTNC Auto Report - made by binhdeptrai </title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
/* ======================= GLOBAL UI ======================= */
body {
    font-family: Inter, sans-serif;
    margin: 0;
    background: #eef2f7;
}

/* Center layout */
.center-box {
    max-width: 900px;
    margin: auto;
    padding: 20px;
}

/* Card Style */
.card {
    background: white;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

/* Buttons */
.btn {
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    background: #2563eb;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: 0.25s;
}
.btn:hover {
    background: #1e4fc7;
}

.btn-secondary {
    background: #10b981;
}
.btn-secondary:hover {
    background: #0d976c;
}

/* Input */
input, select {
    width: 100%;
    padding: 10px;  
    margin-top: 5px;
    margin-bottom: 18px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

/* Header Logo */
.logo-box {
    display: flex;
    align-items: center;
    gap: 15px;
}
.logo-img {
    width: 200px;
    height: 200px;
    border-radius: 14px;
    object-fit: cover;
}

/* Tabs */
.tabs {
    display: flex;
    margin-top: 20px;
}
.tab {
    flex: 1;
    padding: 14px;
    text-align: center;
    background: #dbeafe;
    cursor: pointer;
    font-weight: 600;
    border-radius: 10px 10px 0 0;
}
.tab.active {
    background: white;
    border-bottom: 4px solid #2563eb;
}

/* Animated content */
.tab-content {
    opacity: 0;
    transform: translateX(20px);
    transition: 0.35s;
}
.tab-content.active {
    opacity: 1;
    transform: translateX(0px);
}

/* Center buttons */
.center-btn {
    display: flex;
    justify-content: center;
    gap: 20px;
}

/* Log area */
.log-box {
    background: #fff7ed;
    border-left: 5px solid #f97316;
    padding: 12px;
    border-radius: 8px;
    margin-top: 10px;
}

</style>
</head>

<body>

<!-- ===================== LOGIN SCREEN ===================== -->
<div id="login-screen" style="display:flex; align-items:center; justify-content:center; height:100vh;">
    <div class="card" style="width:450px; animation:fadeIn 0.6s;">
        <div class="logo-box">
            <img src="logo.png" class="logo-img" 
                 style="border: 2px solid #1E90FF; border-radius:10px; padding:5px;">
            <div>
                <div style="font-size:20px; font-weight:700;">DTNC Auto Report</div>
                <div style="font-size:12px; color:#555;">made by binhdeptrai</div>
            </div>
        </div>

        <h3 style="margin-top:20px;">Đăng nhập</h3>

        <label>Tài khoản</label>
        <input id="login-user" value="admin">

        <label>Mật khẩu</label>
        <input id="login-pass" type="password">

        <div class="center-btn" style="margin-top:10px;">
            <button class="btn" onclick="login()">Đăng nhập</button>
        </div>

        <p style="font-size:12px; margin-top:15px; text-align:center;color:#777;">
            Demo Login: <b>Mật khẩu = dtnc123</b>
        </p>
    </div>
</div>


<!-- ===================== MAIN DASHBOARD ===================== -->
<div id="main-app" style="display:none;" class="center-box">

    <div class="logo-box" style="margin-bottom:25px;">
        <img src="logo.png" class="logo-img">
        <div>
            <div style="font-size:26px; font-weight:700;">Auto Report Generator</div>
            <div style="font-size:13px; color:#555;">made by binh</div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs">
        <div class="tab active" onclick="switchTab('report')">Report</div>
        <div class="tab" onclick="switchTab('logs')">Logs</div>
    </div>

    <!-- Content: REPORT -->
    <div id="tab-report" class="card tab-content active">

        <h2>Thông tin thử nghiệm</h2>

        <label>Người thử nghiệm (Tester)</label>
        <select id="tester">
            <option>Nguyễn Văn Bình</option>
            <option>Vương Toàn Hội</option>
            <option>Nguyễn Trọng Đại</option>
            <option>Hoàng Gia Bảo</option>
            <option>Nguyễn Mạnh Tùng</option>
            <option>Lê Anh Thắng</option>
            <option>Ngô Duy Tiến</option>
        </select>

        <label>Ngày bắt đầu (Start)</label>
        <input type="date" id="start-date" onchange="checkDateRules()">

        <label>Ngày kết thúc (Stop)</label>
        <input type="date" id="stop-date" onchange="checkDateRules()">

        <label>Ngày issue báo cáo</label>
        <input type="date" id="issue-date" onchange="checkDateRules()">

        <h2>Mẫu báo cáo</h2>
        <select id="template">
            <option>QCVN 54 + 65</option>
            <option>QCVN 54 + 65 + 55</option>
            <option>QCVN 54 + 65 + 117</option>
            <option>QCVN 47</option>
            <option>QCVN 55</option>
            <option>QCVN 73</option>
            <option>117</option>
            <option>QCVN 54</option>
            <option>QCVN 65</option>
        </select>

        <!-- SỐ ANTEN – CHỈ HIỆN KHI CÓ 65 -->
        <div id="antenna-box" style="display:none;">
            <label>Số anten</label>
            <select id="antenna">
                <option>1x1</option>
                <option>2x2</option>
                <option>3x3</option>
                <option>4x4</option>
            </select>
        </div>

        <!-- BW 160 MHz – CHỈ HIỆN KHI CÓ 65 -->
        <div id="bw160-box" style="display:none;">
            <label>Băng thông 160 MHz</label>
            <select id="bw160">
                <option>Không</option>
                <option>Có</option>
            </select>
        </div>

        <h2>Uploads</h2>

        <label>Application Form</label>
        <input type="file" id="file-app">

        <label>RawDataSheet</label>
        <input type="file" id="file-raw">

        <div class="center-btn" style="margin-top:25px;">
            <button class="btn">Xuất Word</button>
            <button class="btn-secondary">Xuất PDF</button>
        </div>

        <h3>Temp & Humidity (theo ngày Start–Stop)</h3>
        <div id="temp-hum-box" class="card" style="background:#f0f9ff;">
            (Chưa có dữ liệu)
        </div>

    </div>

    <!-- Content: LOGS -->
    <div id="tab-logs" class="card tab-content">
        <h2>Logs</h2>
        <div class="log-box">
            Chưa có lỗi nào.
        </div>
    </div>

</div>
          

<script>

/* =============== Check 65   =============== */    
function updateTemplateOptions() {
    const template = document.getElementById("template").value;
    const antennaBox = document.getElementById("antenna-box");
    const bw160Box = document.getElementById("bw160-box");

    if (template.includes("65")) {
        antennaBox.style.display = "block";
        bw160Box.style.display = "block";
    } else {
        antennaBox.style.display = "none";
        bw160Box.style.display = "none";
    }
}

document.getElementById("template").addEventListener("change", updateTemplateOptions);
window.addEventListener("DOMContentLoaded", updateTemplateOptions);
/* =============== LOGIN CHECK =============== */
function login() {
    let pass = document.getElementById("login-pass").value;
    if(pass === "dtnc123") {
        document.getElementById("login-screen").style.display = "none";
        document.getElementById("main-app").style.display = "block";
    } else {
        alert("Sai mật khẩu!");
    }
}

/* =============== TAB SWITCH ANIMATION =============== */
function switchTab(tab) {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

    if(tab === "report") {
        document.querySelectorAll(".tab")[0].classList.add("active");
        document.getElementById("tab-report").classList.add("active");
    } else {
        document.querySelectorAll(".tab")[1].classList.add("active");
        document.getElementById("tab-logs").classList.add("active");
    }
}

/* =============== DATE RULES CHECK =============== */
function isSunday(dateStr) {
    let d = new Date(dateStr);
    return d.getDay() === 0;
}

function checkDateRules() {
    let s = document.getElementById("start-date").value;
    let e = document.getElementById("stop-date").value;
    let i = document.getElementById("issue-date").value;

    if(s && isSunday(s)) {
        alert("Ngày bắt đầu không được là Chủ nhật!");
        document.getElementById("start-date").value = "";
    }
    if(e && isSunday(e)) {
        alert("Ngày kết thúc không được là Chủ nhật!");
        document.getElementById("stop-date").value = "";
    }       
    if(s && e && new Date(s) > new Date(e)) {
        alert("Ngày kết thúc phải sau ngày bắt đầu!");
        document.getElementById("stop-date").value = "";
    }

        if(i && e && new Date(e) > new Date(i)) {
        alert("Ngày issue phải trùng hoặc sau ngày kết thúc!");
        document.getElementById("issue-date").value = "";
    }

    loadTempHumidity();
}



const WEB_APP_URL = "https://script.google.com/macros/s/AKfycbyN95UJ85f73VVo7NVu_QHFOGAyw4cYwVuIzYUTzRnvPD7B5Buztcnu6ztKAUepBeSyHw/exec";

function toFloat(str) {
    if (str === null || str === undefined) return NaN;
    return parseFloat(String(str).replace(",", "."));
}

function parseSheetDate(v) {
    if (!v) return null;
    if (v instanceof Date) return v;
    if (typeof v === "string" && v.includes("T")) return new Date(v);
    if (typeof v === "string" && /^\d{4}-\d{2}-\d{2}$/.test(v.trim())) return new Date(v.trim());
    if (typeof v === "string" && v.includes("/")) {
        const p = v.trim().split("/");
        if (p.length === 3) return new Date(Number(p[2]), Number(p[1])-1, Number(p[0]));
    }
    if (typeof v === "number") return new Date((v - 25569) * 86400 * 1000);
    return null;
}

async function loadTempHumidity() {
    const startInput = document.getElementById("start-date").value;
    const stopInput  = document.getElementById("stop-date").value;
    if (!startInput || !stopInput) return;

    try {
        const url = `${WEB_APP_URL}?start=${encodeURIComponent(startInput)}&end=${encodeURIComponent(stopInput)}`;
        const res = await fetch(url);
        const json = await res.json();

        if (!json || json.status !== "ok" || !json.minMax) {
            showErr("Lỗi: Web App không trả về dữ liệu hợp lệ.");
            return;
        }

        const [tempMin, tempMax, humMin, humMax] = json.minMax.map(v => toFloat(v));

        const startDate = new Date(startInput);
        const endDate   = new Date(stopInput);
        endDate.setHours(23,59,59);

        let hasData = false;
        if (json.data && json.data.length > 0) {
            for (const r of json.data) {
                const sheetDate = parseSheetDate(r[2]);
                if (!sheetDate) continue;
                if (sheetDate >= startDate && sheetDate <= endDate) {
                    hasData = true;
                    break;
                }
            }
        }

        if (!hasData) {
            showErr("Không có dữ liệu trong khoảng ngày đã chọn.");
            return;
        }

        renderTempHumidity({ tempMin, tempMax, humMin, humMax });

    } catch (err) {
        showErr("Lỗi tải Web App: " + err.message);
    }
}

function showErr(msg) {
    document.getElementById("temp-hum-box").innerHTML = `<b style="color:red">${msg}</b>`;
}

function renderTempHumidity(d) {
    const box = document.getElementById("temp-hum-box");
    const fix = v => Number.isFinite(v) ? v : "N/A";
    box.innerHTML = `
        <table style="width:100%; border-collapse: collapse; font-size:16px;">
            <tr><th>Thông số</th><th>Giá trị</th></tr>
            <tr><td>Nhiệt độ Min</td><td><b>${fix(d.tempMin)}</b></td></tr>
            <tr><td>Nhiệt độ Max</td><td><b>${fix(d.tempMax)}</b></td></tr>
            <tr><td>Độ ẩm Min</td><td><b>${fix(d.humMin)}</b></td></tr>
            <tr><td>Độ ẩm Max</td><td><b>${fix(d.humMax)}</b></td></tr>
        </table>
    `;
}











</script>

</body>
</html>
