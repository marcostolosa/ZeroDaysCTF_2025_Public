const express = require('express');
const puppeteer = require('puppeteer');

const app = express();
const port = 3000;
const FLAG = process.env.FLAG || 'ZeroDays{fake_flag}';

app.use(express.json());

let browser;

(async () => {
    browser = await puppeteer.launch({
        headless: false,
        //pipe: true,
		args: [
			'--no-sandbox',
			'--disable-dev-shm-usage',
			'--disable-gpu'
		],
        executablePath: "/usr/bin/google-chrome-stable"
    });
    console.log('Puppeteer browser instance launched');
})();

app.post('/visit', async (req, res) => {
    const { url } = req.body;

    if (!url) {
        return res.status(400).send({ error: 'URL is required' });
    }

    try {
        const page = await browser.newPage();

        // Allow all popups and new windows
        page.on('popup', async popup => {
            await new Promise(resolve => setTimeout(resolve, 30000)); // Wait 30 seconds
            await popup.close();
        });

        page.on('pageerror', (err) => {
            console.error('Page error:', err);
        });

        await page.evaluateOnNewDocument((flag) => {
            localStorage.setItem('session', flag);
        }, FLAG);

        await page.goto('http://web:5000/', { timeout: 30000, waitUntil: 'domcontentloaded' });

        await page.evaluate((flag) => {
            localStorage.setItem('FLAG', flag);
        }, FLAG);

        await page.goto(url, { timeout: 5000, waitUntil: 'domcontentloaded' });

		const sleep = ms => new Promise(res => setTimeout(res, ms));

		(async () => {
		  console.log(new Date().getSeconds());
		  await sleep(3000);
		  console.log(new Date().getSeconds());
		})();
        //await setTimeout(3000);
        //await page.waitForTimeout(30000); // Wait 30 seconds on the main page

        await page.close();
        res.status(200).send({ message: `Visited ${url}` });
    } catch (error) {
        console.log(error);
        res.status(500).send({ error: 'Failed to visit the URL' });
    }
});

app.listen(port, () => {
    console.log(`Server is running on port ${port}`);
});
