from playwright.sync_api import sync_playwright
from pathlib import Path
with sync_playwright() as p:
 b=p.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox']); page=b.new_page(); errors=[];page.on('pageerror',lambda e:errors.append(str(e)))
 for w in [320,390,768,1366,1920,2560,3840]:
  page=b.new_page(viewport={'width':w,'height':900});page.on('pageerror',lambda e:errors.append(str(e))); page.set_content(Path('index.php').read_text().replace('<script src="assets/app.js"></script>','').replace('<link rel="stylesheet" href="assets/style.css">',''));page.add_style_tag(path='assets/style.css');page.add_script_tag(path='assets/app.js');assert page.evaluate('document.documentElement.scrollWidth <= innerWidth'),w;print('PASS viewport',w)
 page.select_option('#theme','dark');assert page.locator('body').get_attribute('data-theme')=='dark';print('PASS theme')
 page.click('#toggle');assert 'collapsed' in page.locator('body').get_attribute('class');print('PASS sidebar')
 page.click('#listView');assert page.locator('#images').get_attribute('class')=='list';print('PASS gallery mode')
 page.click('[data-width="768"]');assert page.locator('#deviceContent').evaluate('(e)=>e.offsetWidth')==768;print('PASS device report width')
 page.click('#ai');assert page.locator('#toast').is_visible();print('PASS AI empty state')
 assert not errors,errors;print('PASS no uncaught browser errors');b.close()
