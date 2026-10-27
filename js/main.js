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