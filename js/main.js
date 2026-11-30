// 簡單封裝 API 呼叫
const API = {
    async post(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        return res.json();
    },
    async get(url) {
        const res = await fetch(url);
        return res.json();
    }
};

// 取得目前登入用戶
function getUser() {
    const user = localStorage.getItem('user');
    return user ? JSON.parse(user) : null;
}

// 檢查是否登入，沒登入就跳轉
function requireLogin() {
    if (!getUser()) {
        window.location.href = 'login.html';
    }
}

// 登出
function logout() {
    localStorage.removeItem('user');
    window.location.href = 'login.html';
}

// ===== i18n + Google Translate =====
const LANG_KEY = 'app_lang';

function getLang() {
    return localStorage.getItem(LANG_KEY) || 'zh';
}

function setLang(lang) {
    localStorage.setItem(LANG_KEY, lang);
    // Google Translate cookie: /來源/目標
    if (lang === 'en') {
        document.cookie = 'googtrans=/zh-TW/en; path=/';
    } else {
         // 清掉翻譯，回到繁中
        document.cookie = 'googtrans=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
        document.cookie = 'googtrans=/zh-TW/zh-TW; path=/';
    }
    location.reload();
}

// 字典：key → { zh, en }
const i18n = {
    // 通用
    'app.title': { zh: '物流管理系統', en: 'Logistics Management System' },
    'btn.logout': { zh: '登出', en: 'Logout' },
    'btn.back': { zh: '返回首頁', en: 'Back to Home' },
    'btn.confirm': { zh: '確認', en: 'Confirm' },
    'btn.next': { zh: '下一步', en: 'Next' },
    'lang.label': { zh: '語言', en: 'Language' },
    'lang.zh': { zh: '繁體中文', en: 'Traditional Chinese' },
    'lang.en': { zh: 'English', en: 'English' },

    // 登入 / 註冊 / 忘記密碼
    'login.title': { zh: '登入', en: 'Login' },
    'login.password_tab': { zh: '帳戶名 + 密碼', en: 'Username + Password' },
    'login.code_tab': { zh: '電郵驗證碼', en: 'Email Code' },
    'register.title': { zh: '註冊帳號', en: 'Register' },
    'forgot.title': { zh: '忘記密碼', en: 'Forgot Password' },
    'forgot.subtitle': { zh: '透過電郵驗證碼重設密碼', en: 'Reset password with email verification code' },
    'forgot.email': { zh: '電郵', en: 'Email' },
    'forgot.code': { zh: '驗證碼', en: 'Verification Code' },
    'forgot.new_password': { zh: '新密碼', en: 'New Password' },
    'forgot.confirm_password': { zh: '再次確認新密碼', en: 'Confirm New Password' },
    'forgot.send_code': { zh: '發送驗證碼', en: 'Send Code' },
    'forgot.reset': { zh: '確認重設密碼', en: 'Reset Password' },
    'forgot.back_login': { zh: '返回登入', en: 'Back to Login' },
    'err.email_format': { zh: '電郵格式錯誤', en: 'Invalid email format' },
    'err.code_required': { zh: '請輸入驗證碼', en: 'Please enter verification code' },
    'err.password_required': { zh: '請輸入新密碼', en: 'Please enter new password' },
    'err.password_mismatch': { zh: '兩次輸入不相同', en: 'Passwords do not match' },
    'err.password_strength': {
        zh: '密碼強度不足，須符合：\n1. 8個字元或以上\n2. A-Z 至少一個\n3. a-z 至少一個\n4. 0-9 至少一個\n5. !, @, #, $, *, _ 至少一個',
        en: 'Password too weak. Must include:\n1. At least 8 characters\n2. One uppercase letter\n3. One lowercase letter\n4. One digit\n5. One of ! @ # $ * _'
    },
    'ok.reset_success': { zh: '密碼重設成功！即將跳轉登入頁...', en: 'Password reset successful! Redirecting to login...' },

    // 首頁
    'home.title': { zh: '首頁', en: 'Home' },
    'home.welcome': { zh: '歡迎使用物流管理系統，請選擇您需要的功能：', en: 'Welcome. Please choose a function:' },
    'menu.create': { zh: '我要寄件', en: 'Send Package' },
    'menu.track': { zh: '查詢運單', en: 'Track Orders' },
    'menu.address': { zh: '地址簿', en: 'Address Book' },
    'menu.email': { zh: '電郵簿', en: 'Email Book' },
    'menu.account': { zh: '帳戶資訊', en: 'Account' },
    'menu.admin': { zh: '管理快件', en: 'Manage Packages' },

    // 帳戶
    'account.title': { zh: '帳戶資訊', en: 'Account Info' },
    'account.username': { zh: '用戶名', en: 'Username' },
    'account.id': { zh: '用戶 ID', en: 'User ID' },
    'account.email': { zh: '電郵地址', en: 'Email' },
    'account.settings': { zh: '帳戶設定', en: 'Account Settings' },
    'account.change_username': { zh: '修改用戶名', en: 'Change Username' },
    'account.change_password': { zh: '修改密碼', en: 'Change Password' },
    'account.change_email': { zh: '修改電郵', en: 'Change Email' },
    'account.language': { zh: '語言', en: 'Language' },
    'account.version': { zh: '當前版本', en: 'Current Version' },

    // 狀態
    'status.in_transit': { zh: '運送中', en: 'In Transit' },
    'status.delivering': { zh: '派送中', en: 'Delivering' },
    'status.signed': { zh: '已簽收', en: 'Signed' },
    'status.exception': { zh: '例外', en: 'Exception' },
    'status.cancelled': { zh: '取消', en: 'Cancelled' },

    //建立運單
    'create.title': { zh: '建立運單', en: 'Establish a waybill' },
    'create.illustrate': { zh: '第一步：請填寫寄件與收件資料', en: 'Step 1: Fill in the sender and recipient information' },
    'create.addressbook': { zh: '地址簿', en: 'Address Book' },
    'create.sender': { zh: '寄件人資料', en: 'Sender Information' },
    'create.recipient': { zh: '收件人資料', en: 'Recipient Information' },
    'create.name': { zh: '姓名', en: 'name' },
    'create.area': { zh: '區域', en: 'area' },
    'create.address': { zh: '地址（街道、房號...）', en: 'address (street, room number...)' },
    'create.phone': { zh: '區號 / 電話', en: 'area code / telephone number' },
    'create.email': { zh: '電郵', en: 'email (Log in to email)' },
    'create.company': { zh: '公司名稱（選填）', en: 'company name (Optional)' },
    'btn.create_next': { zh: '下一步：運送選項與計費', en: 'Next step: Shipping options and billing' },
    'create_options.title': { zh: '運送選項', en: 'Shipping options' },
    'create_options.illustrate': { zh: '建立運單', en: 'Step 2: Select shipping method and confirm cost' },
    'create_options.express': { zh: '快遞', en: 'express delivery' },
    'create_options.cold_chain': { zh: '冷運', en: 'cold chain' },
    'create_options.express_ill': { zh: '\
首重（首1kg，不足1kg算1kg）：基礎運費 港幣 $30\n\
續重（每 0.5kg）：每增加 0.5kg 加收 港幣 $6\n\
若為易碎品，加收 2% 費用（小數點後兩位）', en: '\
First 1kg (less than 1kg is counted as 1kg): Basic shipping fee HK$30\n\
Additional weight (per 0.5kg): HK$6 for each additional 0.5kg\n\
For fragile items, an additional 2% fee (to two decimal places) will be charged.' },
    'create_options.cold_ill': { zh: '\
首重（首5kg，不足5kg算5kg）：基礎運費 港幣 $30\n\
續重（每 5kg）：每增加 5kg 加收 港幣 $15\n\
若為易碎品，加收 2% 費用（小數點後兩位）', en: '\
First 5kg (less than 5kg is counted as 5kg): Basic shipping fee HK$30\n\
Additional 5kg: HK$15 for each additional 5kg\n\
For fragile items, an additional 2% fee (to two decimal places) will be charged.' },
    'create_options.weight': { zh: '重量（kg）', en: 'weight(kg)' },
    'create_options.fragile_items': { zh: '易碎品（+2%）', en: 'fragile items(+2%)' },
    'create_options.methodsS': { zh: '寄件方式', en: 'Sending methods' },
    'create_options.methodsR': { zh: '收件方式', en: 'Receiving method' },
    'create_options.methods1': { zh: '上門取件', en: 'Door-to-door pickup' },
    'create_options.methods2': { zh: '自寄', en: 'Self-sent' },
    'create_options.methods3': { zh: '上門派件', en: 'Door-to-door delivery' },
    'create_options.methods4': { zh: '自取', en: 'Pick it up yourself' },
    'create_options.methods5': { zh: '上門時間', en: 'On-site service time' },
    'create_options.methods6': { zh: '越快越好', en: 'The sooner the better' },
    'create_options.place1': { zh: '7-11便利店 (朗豪坊)', en: '7-11 Convenience Store (Langham Place)' },
    'create_options.place2': { zh: '7-11便利店 (柯士甸站店)', en: '7-Eleven (Austin Station Store)' },
    'create_options.place3': { zh: '7-11便利店 (旺角道21號店)', en: '7-Eleven (21 Mong Kok Road)' },
    'create_options.item': { zh: '物品描述', en: 'Item Description' },
    'create_options.name': { zh: '姓名：', en: 'name: ' },
    'create_options.area': { zh: '區域：', en: 'area: ' },
    'create_options.address': { zh: '地址：', en: 'address: ' },
    'create_options.phone': { zh: '電話：', en: 'phone: ' },
    'create_options.email': { zh: '電郵：', en: 'email: ' },
    'create_options.company': { zh: '公司名稱：', en: 'company name: ' },
    'create_options.fee': { zh: '費用明細', en: 'Detailed breakdown of expenses' },
    'create_options.confirm': { zh: '確認並前往支付', en: 'Confirm and proceed to payment' },
    'create_options.back': { zh: '返回修改地址', en: 'Return to modified address' },

    //地址簿
    'address_book.title': { zh: '地址簿', en: 'Address Book' },
    'address_book.add_address': { zh: '新增地址', en: 'Add Address Book' },
    'address_book.default': { zh: '預設', en: 'default' },
    'address_book.select': { zh: '選擇此地址', en: 'select this address' },
    'address_book.set': { zh: '設為預設', en: 'set as preset' },
    'address_book.edit': { zh: '編輯', en: 'edit' },
    'address_book.delete': { zh: '刪除', en: 'delete' },
    'address_form.title': { zh: '地址信息', en: 'Address Book' },
    'address_form.confirm': { zh: '返回地址簿', en: 'Confirm' },
    'address_form.clear': { zh: '返回地址簿', en: 'Clear' },
    'address_form.back': { zh: '返回地址簿', en: 'Back' },
};

function t(key) {
    const lang = getLang();
    const item = i18n[key];
    if (!item) return key;
    return item[lang] || item.zh || key;
}

function applyI18n() {
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        const val = t(key);
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            if (el.placeholder !== undefined) el.placeholder = val;
        } else {
            el.innerText = val;
        }
    });
    const titleEl = document.querySelector('title');
    if (titleEl && titleEl.dataset.i18n) {
        titleEl.innerText = t(titleEl.dataset.i18n);
    }
}

function hideGoogleBar() {
    if (document.getElementById('gt-hide-style')) return;
    const style = document.createElement('style');
    style.id = 'gt-hide-style';
    style.textContent = `
        .goog-te-banner-frame, .skiptranslate, #goog-gt-tt, .goog-te-balloon-frame {
            display: none !important;
        }
        body { top: 0 !important; position: static !important; }
        .goog-text-highlight { background: none !important; box-shadow: none !important; }
        .goog-te-combo { display: none !important; }
    `;
    document.head.appendChild(style);
}

function triggerGoogleTranslate(langCode) {
    // langCode: 'en' or 'zh-TW'
    let tries = 0;
    const timer = setInterval(function () {
        const sel = document.querySelector('.goog-te-combo');
        tries++;
        if (sel) {
            if (sel.value !== langCode) {
                sel.value = langCode;
                sel.dispatchEvent(new Event('change'));
            }
            clearInterval(timer);
        }
        if (tries > 40) clearInterval(timer); // 約 10 秒後放棄
    }, 250);
}

function loadGoogleTranslate() {
    if (document.getElementById('google-translate-script')) {
        // 腳本已在，直接觸發
        if (getLang() === 'en') triggerGoogleTranslate('en');
        return;
    }

    if (!document.getElementById('google_translate_element')) {
        const div = document.createElement('div');
        div.id = 'google_translate_element';
        div.style.display = 'none';
        document.body.appendChild(div);
    }

    window.googleTranslateElementInit = function () {
        new google.translate.TranslateElement({
            pageLanguage: 'zh-TW',
            includedLanguages: 'en,zh-TW',
            autoDisplay: false
        }, 'google_translate_element');

        if (getLang() === 'en') {
            triggerGoogleTranslate('en');
        }
    };

    const s = document.createElement('script');
    s.id = 'google-translate-script';
    s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
    document.body.appendChild(s);
}

document.addEventListener('DOMContentLoaded', function () {
    applyI18n();

    const lang = getLang();
    hideGoogleBar();

    // 兩種語言都載入元件，方便切換；只有 en 才觸發翻成英文
    loadGoogleTranslate();
    if (lang === 'en') {
        triggerGoogleTranslate('en');
    } else {
        triggerGoogleTranslate('zh-TW');
    }
});

// 頁面載入後自動套用
document.addEventListener('DOMContentLoaded', applyI18n);

