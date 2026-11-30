
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Tagihan - BagiBill</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --yellow: #F9E7A2;
            --yellow-dark: #E9C85B;
            --brown: #493A2B;
            --text: #554735;
            --white: #FFFFFF;
            --background: #FFFCF3;
            --border: #EFE5C9;
            --green: #547A50;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--background);
            color: var(--brown);
        }

        nav {
            background: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            font-size: 27px;
            font-weight: 900;
            color: var(--brown);
            text-decoration: none;
        }

        .back-link {
            text-decoration: none;
            color: var(--text);
            font-weight: 800;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px 60px;
        }

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading h1 {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 7px;
        }

        .heading p {
            color: #81735F;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .bill-info {
            background: var(--yellow);
            text-align: center;
            border: none;
        }

        .bill-info h2 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .bill-info p {
            color: #68573D;
        }

        .creator {
            margin-top: 15px;
            font-size: 14px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .member-card {
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .member-card h3 {
            font-size: 18px;
            margin-bottom: 13px;
        }

        .order-line,
        .detail-line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin: 9px 0;
            font-size: 14px;
        }

        .order-line {
            color: #766A57;
        }

        .detail-line {
            color: #766A57;
        }

        .member-total {
            border-top: 1px dashed var(--border);
            padding-top: 13px;
            margin-top: 13px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-weight: 900;
        }

        .grand-total {
            background: var(--yellow);
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            font-weight: 900;
            font-size: 18px;
        }

        .grand-total strong {
            font-size: 23px;
        }

        .share-card {
            text-align: center;
        }

        .share-card h2 {
            margin-bottom: 7px;
        }

        .share-card p {
            color: #81735F;
            font-size: 14px;
            margin-bottom: 17px;
        }

        .share-link {
            display: flex;
            gap: 8px;
            margin-bottom: 13px;
        }

        .share-link input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            font-family: inherit;
            color: var(--text);
            background: #FFFEFA;
        }

        button {
            border: none;
            border-radius: 10px;
            padding: 13px 18px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
        }

        .copy-button,
        .share-button {
            background: var(--yellow);
            color: var(--brown);
        }

        .share-button {
            width: 100%;
        }

        .new-button {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: var(--text);
            font-weight: 900;
        }

        .error {
            text-align: center;
            color: #B94C43;
            padding: 30px 10px;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 600px) {
            nav {
                padding: 16px 5%;
            }

            .heading h1 {
                font-size: 27px;
            }

            .card {
                padding: 19px;
            }

            .share-link {
                flex-direction: column;
            }

            .grand-total {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="/" class="logo">BagiBill</a>
    <a href="/" class="back-link">Home</a>
</nav>

<main class="container">

    <div class="heading">
        <h1>Hasil Tagihan</h1>
        <p>Berikut rincian pembagian tagihan kamu.</p>
    </div>

    <div id="errorMessage" class="card error hidden">
        <h2>Tagihan Tidak Ditemukan</h2>
        <p>Link tagihan tidak valid atau data tidak tersedia.</p>
        <a href="/create-bill" class="new-button">Buat Tagihan Baru</a>
    </div>

    <div id="billContent" class="hidden">

        <section class="card bill-info">
            <h2 id="billName">Nama Tagihan</h2>
            <p>Rincian pembagian tagihan BagiBill</p>
            <div class="creator">
                Dibuat oleh <strong id="creatorName"></strong>
            </div>
        </section>

        <section class="card">
            <h2 class="section-title">Rincian Pembayaran</h2>
            <div id="memberResults"></div>
        </section>

        <section class="card grand-total">
            <span>Total Keseluruhan</span>
            <strong id="grandTotal">Rp0</strong>
        </section>

        <section class="card share-card">
            <h2>Bagikan Tagihan</h2>
            <p>Salin link berikut agar anggota lain dapat melihat rincian tagihan ini.</p>

            <div class="share-link">
                <input type="text" id="shareUrl" readonly>
                <button type="button" class="copy-button" onclick="copyLink()">
                    Salin Link
                </button>
            </div>

            <button type="button" class="share-button" onclick="shareBill()">
                Bagikan Tagihan
            </button>
        </section>

    </div>

    <a href="/create-bill" class="new-button">+ Buat Tagihan Baru</a>

</main>

<script>
    function formatRupiah(value) {
        return 'Rp' + Math.round(value).toLocaleString('id-ID');
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function decodeBillData(encoded) {
        const base64 = encoded
            .replace(/-/g, '+')
            .replace(/_/g, '/');

        const binary = atob(base64);
        const bytes = Uint8Array.from(binary, char => char.charCodeAt(0));

        return JSON.parse(new TextDecoder().decode(bytes));
    }

    function showError() {
        document.getElementById('errorMessage').classList.remove('hidden');
    }

    function displayBill() {
        const params = new URLSearchParams(window.location.search);
        const encodedData = params.get('data');

        if (!encodedData) {
            showError();
            return;
        }

        try {
            const bill = decodeBillData(encodedData);

            if (
                !bill.creator ||
                !bill.billName ||
                !Array.isArray(bill.members) ||
                bill.members.length === 0
            ) {
                showError();
                return;
            }

            let subtotalAll = 0;
            let taxTotal = 0;

            bill.members.forEach(member => {
                if (
                    !member.name ||
                    !Array.isArray(member.orders) ||
                    member.orders.length === 0
                ) {
                    throw new Error('Data anggota tidak valid');
                }

                const subtotal = member.orders.reduce((sum, order) => {
                    const price = Number(order.price);

                    if (!order.name || !Number.isFinite(price) || price <= 0) {
                        throw new Error('Data pesanan tidak valid');
                    }

                    return sum + price;
                }, 0);

                subtotalAll += subtotal;
            });

            if (bill.taxMode === 'percent') {
                const rate = Number(bill.taxValue) || 0;

                if (!Number.isFinite(rate) || rate < 0) {
                    throw new Error('Nilai PPN tidak valid');
                }

                taxTotal = subtotalAll * rate / 100;
            } else if (bill.taxMode === 'nominal') {
                taxTotal = Number(bill.taxValue) || 0;

                if (!Number.isFinite(taxTotal) || taxTotal < 0) {
                    throw new Error('Nilai PPN tidak valid');
                }
            } else {
                throw new Error('Metode PPN tidak valid');
            }

            document.getElementById('billName').textContent = bill.billName;
            document.getElementById('creatorName').textContent = bill.creator;

            const container = document.getElementById('memberResults');

            bill.members.forEach(member => {
                const subtotal = member.orders.reduce(
                    (sum, order) => sum + Number(order.price), 0
                );

                const allocatedTax = subtotalAll > 0
                    ? taxTotal * subtotal / subtotalAll
                    : 0;

                const total = subtotal + allocatedTax;

                const ordersHTML = member.orders.map(order => `
                    <div class="order-line">
                        <span>${escapeHTML(order.name)}</span>
                        <span>${formatRupiah(Number(order.price))}</span>
                    </div>
                `).join('');

                const card = document.createElement('div');
                card.className = 'member-card';

                card.innerHTML = `
                    <h3>${escapeHTML(member.name)}</h3>

                    ${ordersHTML}

                    <div class="detail-line">
                        <span>Subtotal</span>
                        <span>${formatRupiah(subtotal)}</span>
                    </div>

                    <div class="detail-line">
                        <span>Alokasi PPN</span>
                        <span>${formatRupiah(allocatedTax)}</span>
                    </div>

                    <div class="member-total">
                        <span>Total Bayar</span>
                        <span>${formatRupiah(total)}</span>
                    </div>
                `;

                container.appendChild(card);
            });

            document.getElementById('grandTotal').textContent =
                formatRupiah(subtotalAll + taxTotal);

            document.getElementById('shareUrl').value = window.location.href;

            document.getElementById('billContent').classList.remove('hidden');

        } catch (error) {
            showError();
        }
    }

    async function copyLink() {
        const url = document.getElementById('shareUrl').value;

        try {
            await navigator.clipboard.writeText(url);
            alert('Link tagihan berhasil disalin!');
        } catch (error) {
            const input = document.getElementById('shareUrl');
            input.select();
            input.setSelectionRange(0, 99999);
            document.execCommand('copy');
            alert('Link tagihan berhasil disalin!');
        }
    }

    async function shareBill() {
        const url = document.getElementById('shareUrl').value;
        const billName = document.getElementById('billName').textContent;

        if (navigator.share) {
            try {
                await navigator.share({
                    title: 'Tagihan BagiBill',
                    text: 'Lihat rincian tagihan: ' + billName,
                    url: url
                });
            } catch (error) {
                if (error.name !== 'AbortError') {
                    alert('Gagal membagikan link. Silakan salin link secara manual.');
                }
            }
        } else {
            copyLink();
        }
    }

    displayBill();
</script>

</body>
</html>
