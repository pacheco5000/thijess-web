const express = require('express');
const bodyParser = require('body-parser');
const venom = require('venom-bot');

const app = express();
let clientZap = null;
let qrCodeBase64 = null;

// Inicia o Venom
venom
  .create(
    {
      session: 'thijess-session',
      headless: false, // MOSTRAR o navegador para evitar erro com Chrome 138+
      browserArgs: ['--no-sandbox'],
      executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe' // ajuste se necessário
    },
    (base64Qrimg) => {
      qrCodeBase64 = base64Qrimg;
      console.log('📲 QR Code atualizado!');
    }
  )
  .then((client) => {
    clientZap = client;
    console.log('✅ Venom conectado com sucesso!');
  })
  .catch((erro) => {
    console.error('Erro ao iniciar o Venom:', erro);
  });

// Middleware
app.use(bodyParser.json());

// Endpoint para retornar o QR Code
app.get('/qrcode', (req, res) => {
  if (qrCodeBase64) {
    res.json({ qr: qrCodeBase64 });
  } else {
    res.status(404).json({ erro: 'QR Code ainda não gerado.' });
  }
});

// Endpoint para envio de mensagens
app.post('/send', async (req, res) => {
  const { numero, mensagem } = req.body;

  if (!clientZap) {
    return res.status(500).json({ erro: 'Bot ainda não está pronto' });
  }

  try {
    const numeroComWhats = `${numero}@c.us`;
    await clientZap.sendText(numeroComWhats, mensagem);
    res.json({ sucesso: true, numero, mensagem });
  } catch (err) {
    console.error('Erro ao enviar mensagem:', err.message);
    res.status(500).json({ erro: 'Erro ao enviar', detalhes: err.message });
  }
});

// Inicia o servidor
app.listen(3000, () => {
  console.log('🟢 API Venom disponível em http://localhost:3000');
});
