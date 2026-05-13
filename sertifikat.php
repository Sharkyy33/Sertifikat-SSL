<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SSL Generator v1.0</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/forge/1.3.1/forge.min.js"></script>
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Courier New', monospace; background: #0f1117; color: #e2e8f0; min-height: 100vh; padding: 2rem; }
  .header { text-align: center; margin-bottom: 2.5rem; }
  .header h1 { font-size: 2rem; font-weight: 700; color: #fff; }
  .header h1 span { color: #22c55e; }
  .header p { color: #64748b; font-size: 0.875rem; margin-top: 0.4rem; font-family: sans-serif; }
  .layout { display: grid; grid-template-columns: 370px 1fr; gap: 1.5rem; max-width: 1100px; margin: 0 auto; }
  .card { background: #1e2230; border-radius: 12px; padding: 1.75rem; border: 1px solid #2d3748; }
  .card-title { display: flex; align-items: center; gap: 0.5rem; font-size: 1rem; font-weight: 600; color: #fff; margin-bottom: 1.5rem; font-family: sans-serif; }
  .field { margin-bottom: 1.1rem; }
  .field label { display: block; font-size: 0.8rem; color: #94a3b8; margin-bottom: 0.4rem; font-family: sans-serif; font-weight: 500; }
  .field input { width: 100%; background: #0f1117; border: 1px solid #2d3748; border-radius: 8px; padding: 0.6rem 0.85rem; color: #e2e8f0; font-family: 'Courier New', monospace; font-size: 0.875rem; outline: none; transition: border-color 0.2s; }
  .field input:focus { border-color: #22c55e; }
  .field input::placeholder { color: #475569; }
  .btn { width: 100%; padding: 0.85rem; background: #22c55e; color: #0f1117; border: none; border-radius: 8px; font-size: 0.95rem; font-weight: 700; cursor: pointer; font-family: sans-serif; margin-top: 0.5rem; transition: background 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; }
  .btn:hover { background: #16a34a; }
  .btn:disabled { background: #374151; color: #6b7280; cursor: not-allowed; }
  .terminal { background: #0d1117; border-radius: 12px; border: 1px solid #2d3748; display: flex; flex-direction: column; }
  .terminal-bar { background: #1e2230; padding: 0.75rem 1rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #2d3748; border-radius: 12px 12px 0 0; }
  .dots { display: flex; gap: 6px; }
  .dot { width: 12px; height: 12px; border-radius: 50%; }
  .dot-red { background: #ff5f57; }
  .dot-yellow { background: #ffbd2e; }
  .dot-green { background: #28ca41; }
  .terminal-label { font-size: 0.75rem; color: #64748b; }
  .terminal-body { padding: 1.5rem; flex: 1; }
  .output-section { margin-bottom: 1.5rem; }
  .output-title { font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; margin-bottom: 0.6rem; font-family: sans-serif; }
  .output-title.crt { color: #22c55e; }
  .output-title.key { color: #f59e0b; }
  .output-title.csr { color: #38bdf8; }
  .output-box { background: #161b22; border: 1px solid #2d3748; border-radius: 8px; padding: 1rem; padding-right: 3.5rem; font-size: 0.68rem; line-height: 1.6; word-break: break-all; white-space: pre-wrap; color: #94a3b8; max-height: 175px; overflow-y: auto; position: relative; }
  .copy-btn { position: absolute; top: 8px; right: 8px; background: #2d3748; border: none; border-radius: 5px; color: #94a3b8; font-size: 0.7rem; padding: 3px 8px; cursor: pointer; font-family: sans-serif; }
  .copy-btn:hover { background: #374151; color: #e2e8f0; }
  .placeholder-msg { color: #374151; font-size: 0.85rem; text-align: center; padding: 4rem 0; font-family: sans-serif; line-height: 1.7; }
  .status-bar { margin-top: 1rem; padding: 0.6rem 0.85rem; border-radius: 8px; font-size: 0.8rem; font-family: sans-serif; display: none; }
  .status-bar.success { background: #052e16; color: #86efac; border: 1px solid #166534; display: block; }
  .status-bar.error { background: #450a0a; color: #fca5a5; border: 1px solid #7f1d1d; display: block; }
  .meta-info { margin-top: 0.75rem; font-size: 0.75rem; color: #475569; font-family: sans-serif; }
  .meta-info span { color: #22c55e; }
  .dl-row { display: flex; gap: 0.75rem; flex-wrap: wrap; }
  .dl-btn { background: #1e2230; border: 1px solid #2d3748; border-radius: 6px; color: #94a3b8; font-size: 0.78rem; padding: 6px 14px; cursor: pointer; font-family: sans-serif; }
  .dl-btn:hover { background: #2d3748; color: #e2e8f0; }
  .spinner { width: 16px; height: 16px; border: 2px solid #0f1117; border-top-color: transparent; border-radius: 50%; animation: spin 0.7s linear infinite; display: none; }
  @keyframes spin { to { transform: rotate(360deg); } }
  @media (max-width: 768px) { .layout { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<div class="header">
  <h1>SSL Generator <span>v1.0</span></h1>
  <p>Hasil Implementasi Praktikum Kriptografi Asimetris</p>
</div>

<div class="layout">
  <div class="card">
    <div class="card-title">✏️ Identitas CSR</div>
    <div class="field">
      <label>Negara (Country Code)</label>
      <input type="text" id="country" maxlength="2" value="ID" placeholder="Misal: ID">
    </div>
    <div class="field">
      <label>Provinsi (State)</label>
      <input type="text" id="state" placeholder="Misal: Kalimantan Barat">
    </div>
    <div class="field">
      <label>Kota (Locality)</label>
      <input type="text" id="locality" placeholder="Misal: Pontianak">
    </div>
    <div class="field">
      <label>Organisasi</label>
      <input type="text" id="org" placeholder="Misal: Kampus UM Pontianak">
    </div>
    <div class="field">
      <label>Common Name (Domain)</label>
      <input type="text" id="cn" placeholder="Misal: webku.local">
    </div>
    <button class="btn" id="generateBtn" onclick="generateSSL()">
      <div class="spinner" id="spinner"></div>
      <span id="btnText">⚡ Generate SSL</span>
    </button>
    <div class="status-bar" id="statusBar"></div>
    <div class="meta-info" id="metaInfo"></div>
  </div>

  <div class="terminal">
    <div class="terminal-bar">
      <div class="dots">
        <div class="dot dot-red"></div>
        <div class="dot dot-yellow"></div>
        <div class="dot dot-green"></div>
      </div>
      <div class="terminal-label">X.509 Output Terminal</div>
    </div>
    <div class="terminal-body" id="terminalBody">
      <div class="placeholder-msg">
        🔐<br><br>
        Isi form di sebelah kiri,<br>
        lalu klik <strong>Generate SSL</strong><br>
        untuk membuat sertifikat X.509 baru.
      </div>
    </div>
  </div>
</div>

<script>
function generateSSL() {
  const country  = document.getElementById('country').value.trim().toUpperCase() || 'ID';
  const state    = document.getElementById('state').value.trim() || 'State';
  const locality = document.getElementById('locality').value.trim() || 'City';
  const org      = document.getElementById('org').value.trim() || 'Organization';
  const cn       = document.getElementById('cn').value.trim() || 'localhost';

  const btn     = document.getElementById('generateBtn');
  const spinner = document.getElementById('spinner');
  const btnText = document.getElementById('btnText');
  const status  = document.getElementById('statusBar');
  const meta    = document.getElementById('metaInfo');

  if (typeof forge === 'undefined') {
    status.className = 'status-bar error';
    status.textContent = '❌ Library belum termuat. Refresh halaman dan coba lagi.';
    return;
  }

  btn.disabled = true;
  spinner.style.display = 'block';
  btnText.textContent = 'Generating RSA-2048...';
  status.className = 'status-bar';
  meta.textContent = '';

  setTimeout(function() {
    try {
      var keypair = forge.pki.rsa.generateKeyPair({ bits: 2048, e: 0x10001 });

      var attrs = [
        { name: 'countryName',         value: country  },
        { name: 'stateOrProvinceName', value: state    },
        { name: 'localityName',        value: locality },
        { name: 'organizationName',    value: org      },
        { name: 'commonName',          value: cn       }
      ];

      var csr = forge.pki.createCertificationRequest();
      csr.publicKey = keypair.publicKey;
      csr.setSubject(attrs);
      csr.sign(keypair.privateKey, forge.md.sha256.create());

      var cert = forge.pki.createCertificate();
      cert.publicKey = keypair.publicKey;
      cert.serialNumber = '01';
      cert.validity.notBefore = new Date();
      cert.validity.notAfter  = new Date();
      cert.validity.notAfter.setFullYear(cert.validity.notBefore.getFullYear() + 1);
      cert.setSubject(attrs);
      cert.setIssuer(attrs);
      cert.setExtensions([
        { name: 'basicConstraints', cA: false },
        { name: 'keyUsage', digitalSignature: true, keyEncipherment: true },
        { name: 'subjectAltName', altNames: [{ type: 2, value: cn }] }
      ]);
      cert.sign(keypair.privateKey, forge.md.sha256.create());

      var certPem = forge.pki.certificateToPem(cert);
      var keyPem  = forge.pki.privateKeyToPem(keypair.privateKey);
      var csrPem  = forge.pki.certificationRequestToPem(csr);

      window._sslData = { cert: certPem, key: keyPem, csr: csrPem };
      renderOutput(certPem, keyPem, csrPem, cn, org, country);

      status.className = 'status-bar success';
      status.textContent = '✅ Sertifikat berhasil dibuat — berlaku 365 hari';

      var now = new Date();
      var exp = new Date(now); exp.setFullYear(exp.getFullYear() + 1);
      meta.innerHTML = 'Dibuat: <span>' + now.toLocaleDateString('id-ID') + '</span> &nbsp;|&nbsp; Exp: <span>' + exp.toLocaleDateString('id-ID') + '</span> &nbsp;|&nbsp; Algo: <span>RSA-2048 / SHA-256</span>';

    } catch(e) {
      status.className = 'status-bar error';
      status.textContent = '❌ Gagal: ' + e.message;
    } finally {
      btn.disabled = false;
      spinner.style.display = 'none';
      btnText.textContent = '⚡ Generate SSL';
    }
  }, 50);
}

function renderOutput(cert, key, csr, cn, org, country) {
  document.getElementById('terminalBody').innerHTML =
    '<div class="output-section">' +
      '<div class="output-title crt">🔒 SERVER CERTIFICATE (.CRT)</div>' +
      '<div class="output-box" id="certBox">' + esc(cert) + '<button class="copy-btn" onclick="cp(\'cert\',this)">Copy</button></div>' +
    '</div>' +
    '<div class="output-section">' +
      '<div class="output-title key">🔑 PRIVATE KEY (.KEY)</div>' +
      '<div class="output-box" id="keyBox">' + esc(key) + '<button class="copy-btn" onclick="cp(\'key\',this)">Copy</button></div>' +
    '</div>' +
    '<div class="output-section">' +
      '<div class="output-title csr">📄 CERTIFICATE SIGNING REQUEST (.CSR)</div>' +
      '<div class="output-box" id="csrBox">' + esc(csr) + '<button class="copy-btn" onclick="cp(\'csr\',this)">Copy</button></div>' +
    '</div>' +
    '<div class="output-section">' +
      '<div class="output-title" style="color:#a78bfa">⬇ DOWNLOAD FILE</div>' +
      '<div class="dl-row">' +
        '<button class="dl-btn" onclick="dl(\'server.crt\',\'cert\')">server.crt</button>' +
        '<button class="dl-btn" onclick="dl(\'private.key\',\'key\')">private.key</button>' +
        '<button class="dl-btn" onclick="dl(\'server.csr\',\'csr\')">server.csr</button>' +
      '</div>' +
    '</div>';
}

function esc(s) {
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function cp(type, btn) {
  var text = window._sslData[type];
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(text).then(function() {
      btn.textContent = 'Copied!';
      setTimeout(function(){ btn.textContent = 'Copy'; }, 2000);
    });
  } else {
    var ta = document.createElement('textarea');
    ta.value = text;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    btn.textContent = 'Copied!';
    setTimeout(function(){ btn.textContent = 'Copy'; }, 2000);
  }
}

function dl(name, type) {
  var content = window._sslData[type];
  var blob = new Blob([content], { type: 'text/plain' });
  var a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = name;
  a.click();
}
</script>
</body>
</html>