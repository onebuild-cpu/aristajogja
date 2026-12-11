"""Shopee marketplace worker.

Holds the Shopee layout script, JSON-LD and DOM extraction.
"""

from __future__ import annotations

from scraper_common import *  # noqa: F401,F403

MARKETPLACE = "shopee"

READY_SELECTOR = "main h1, [data-sqe='name'], section h1, div[class*='product-briefing']"

SELECTORS: Dict[str, Dict[str, Any]] = {
    "ready": READY_SELECTOR,
    "price": ["div[class*='price']"],
    "image": ["img[src*='susercontent.com']", "img.item-gallery__image-photo", "img"],
    "shop_link": "a[href*='/shop/']",
    "vendor": [
        "[class*='shop-name' i]",
        "[class*='seller-name' i]",
        "[class*='store-name' i]",
        "[class*='seller']",
        "[class*='shop']",
    ],
}


SHOPEE_LAYOUT_JS = r"""
() => {
    const clean = (value) => (value || '').replace(/\s+/g, ' ').trim();
    const cleanMultiline = (value) => {
        return (value || '')
            .replace(/\r/g, '')
            .replace(/[ \t]+/g, ' ')
            .replace(/ *\n */g, '\n')
            .replace(/\n{3,}/g, '\n\n')
            .trim();
    };
    const isVisible = (el) => {
        if (!el) return false;
        const style = getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) return false;
        if (style.display === 'none' || style.visibility === 'hidden' || parseFloat(style.opacity || '1') === 0) {
            return false;
        }
        return true;
    };
    const isExcluded = (el) => {
        for (let node = el; node; node = node.parentElement) {
            if (node.tagName === 'NAV' || node.tagName === 'HEADER' || node.tagName === 'FOOTER') {
                return true;
            }
            const role = (node.getAttribute('role') || '').toLowerCase();
            if (role === 'dialog' || (node.getAttribute('aria-modal') || '').toLowerCase() === 'true') {
                return true;
            }
        }
        return false;
    };

    const root = document.querySelector('main') || document.body;

    // 1. Title: prefer visible H1 inside main / product briefing, ignoring "Shopee" logo header
    let headingEl = null;
    let titleText = '';
    const titleCandidates = [];
    for (const el of root.querySelectorAll('h1, [data-sqe="name"]')) {
        if (!isVisible(el) || isExcluded(el)) continue;
        const text = clean(el.innerText || el.textContent || '');
        if (!text || text.toLowerCase() === 'shopee' || text.length < 3 || text.length > 400) continue;
        const rect = el.getBoundingClientRect();
        if (rect.top < 0 || rect.top > 900) continue;
        const fontSize = parseFloat(getComputedStyle(el).fontSize) || 0;
        titleCandidates.push({el, text, top: rect.top, fontSize, isH1: el.tagName === 'H1' ? 0 : 1});
    }
    titleCandidates.sort((a, b) => {
        if (a.isH1 !== b.isH1) return a.isH1 - b.isH1;
        if (b.fontSize !== a.fontSize) return b.fontSize - a.fontSize;
        return a.top - b.top;
    });
    if (titleCandidates.length) {
        headingEl = titleCandidates[0].el;
        titleText = titleCandidates[0].text;
        headingEl.setAttribute('data-scraper-heading', '1');
    }
    const headingTop = headingEl ? headingEl.getBoundingClientRect().top : 150;

    // 2. Price: find main selling price near heading, excluding strikethrough/vouchers/installments
    let priceNode = null;
    const priceCandidates = [];
    for (const el of root.querySelectorAll('div, span, p')) {
        if (!isVisible(el) || isExcluded(el)) continue;
        if (el.closest('del, s, [style*="line-through"]')) continue;
        const style = getComputedStyle(el);
        if ((style.textDecorationLine || '').includes('line-through')) continue;
        const text = clean(el.innerText || el.textContent || '');
        if (!text || text.length > 70) continue;
        if (!/^Rp\s*\d[\d.,]*(?:\s*-\s*Rp\s*\d[\d.,]*)?$/i.test(text)) continue;
        const rect = el.getBoundingClientRect();
        if (rect.top < Math.max(0, headingTop - 40) || rect.top > headingTop + 420) continue;
        if (rect.left < 250) continue;
        const fontSize = parseFloat(style.fontSize) || 0;
        if (fontSize < 16) continue;
        priceCandidates.push({
            el,
            text,
            fontSize,
            distance: Math.abs(rect.top - headingTop),
            childCount: el.children.length,
        });
    }
    priceCandidates.sort((a, b) => {
        if (b.fontSize !== a.fontSize) return b.fontSize - a.fontSize;
        if (a.childCount !== b.childCount) return a.childCount - b.childCount;
        return a.distance - b.distance;
    });
    if (priceCandidates.length) {
        priceNode = priceCandidates[0];
        priceNode.el.setAttribute('data-scraper-price', '1');
    }

    // 3. Product rating and sold count near heading (between heading and price)
    let ratingText = '';
    let soldText = '';
    for (const el of root.querySelectorAll('div, span, button, a')) {
        if (!isVisible(el) || isExcluded(el)) continue;
        const rect = el.getBoundingClientRect();
        if (rect.top < Math.max(0, headingTop - 20) || rect.top > headingTop + 260) continue;
        if (rect.left < 250) continue;
        const text = clean(el.innerText || el.textContent || '');
        if (!text || text.length > 60) continue;
        if (!soldText && /\d+(?:[.,]\d+)?\s*(?:rb|ribu|k|jt|juta|m)?\+?\s*terjual/i.test(text)) {
            soldText = text;
        }
        if (!ratingText && /^[0-5](?:[.,]\d{1,2})?$/.test(text)) {
            const val = parseFloat(text.replace(',', '.'));
            if (val > 0 && val <= 5.0 && text.includes('.')) {
                ratingText = text;
            }
        }
    }

    // 4. Seller / Shop info (usually has "Kunjungi Toko" or "Chat Sekarang" nearby)
    let vendorName = '';
    let storeRating = '';
    const actionLinks = Array.from(root.querySelectorAll('a[href]')).filter((a) => {
        if (!isVisible(a) || isExcluded(a)) return false;
        const href = a.getAttribute('href') || '';
        const text = clean(a.innerText || a.textContent || '');
        return /kunjungi toko|visit shop/i.test(text) || /^\/shop\/\d+/i.test(href);
    });
    let sellerContainer = null;
    if (actionLinks.length) {
        let node = actionLinks[0].parentElement;
        for (let i = 0; i < 6 && node; i++) {
            const rect = node.getBoundingClientRect();
            if (rect.height >= 60 && rect.height <= 260 && rect.width >= 400) {
                sellerContainer = node;
                break;
            }
            node = node.parentElement;
        }
    }
    if (sellerContainer) {
        for (const a of sellerContainer.querySelectorAll('a[href]')) {
            const href = a.getAttribute('href') || '';
            const text = clean(a.innerText || a.textContent || '');
            if (!text || text.length > 80) continue;
            if (/kunjungi toko|visit shop|chat sekarang|chat now/i.test(text)) continue;
            if (href.startsWith('/') && !href.includes('/product/')) {
                vendorName = text;
                break;
            }
        }
        if (!vendorName) {
            for (const el of sellerContainer.querySelectorAll('div, span')) {
                if (el.children.length > 0) continue;
                const text = clean(el.innerText || el.textContent || '');
                if (!text || text.length < 2 || text.length > 60) continue;
                if (/aktif|online|kunjungi|chat|penilaian|produk|persentase|bergabung|pengikut/i.test(text)) continue;
                if (/^\d/.test(text)) continue;
                vendorName = text;
                break;
            }
        }
    }

    // 5. Main product image
    let imageSrc = '';
    const ogImg = document.querySelector('meta[property="og:image"]');
    if (ogImg) {
        const content = (ogImg.getAttribute('content') || '').trim();
        if (content && !/(logo|icon|badge|avatar)/i.test(content)) {
            imageSrc = content;
        }
    }
    if (!imageSrc) {
        const imgs = [];
        for (const img of root.querySelectorAll('img')) {
            if (!isVisible(img) || isExcluded(img)) continue;
            const rect = img.getBoundingClientRect();
            if (rect.width < 250 || rect.height < 250) continue;
            if (rect.top < 0 || rect.top > 850) continue;
            const src = img.currentSrc || img.src || img.getAttribute('data-src') || '';
            if (!src || /(logo|icon|badge|avatar|sprite)/i.test(src)) continue;
            imgs.push({src, area: rect.width * rect.height});
        }
        imgs.sort((a, b) => b.area - a.area);
        if (imgs.length) imageSrc = imgs[0].src;
    }

    // 6. Product description ("Deskripsi Produk")
    let descriptionText = '';
    for (const heading of root.querySelectorAll('h2, h3, div, p')) {
        if (!isVisible(heading) || isExcluded(heading)) continue;
        const text = clean(heading.innerText || heading.textContent || '');
        if (/^deskripsi produk$/i.test(text)) {
            let section = heading.parentElement;
            for (let i = 0; i < 4 && section; i++) {
                const candidate = cleanMultiline(section.innerText || section.textContent || '');
                if (candidate.length > 40) {
                    descriptionText = candidate.replace(/^deskripsi produk\s*/i, '').trim();
                    break;
                }
                section = section.parentElement;
            }
            if (descriptionText) break;
        }
    }

    return {
        title: titleText,
        price_text: priceNode ? priceNode.text : '',
        sold_text: soldText,
        product_rating: ratingText,
        vendor_name: vendorName,
        store_rating: storeRating,
        image: imageSrc,
        description: descriptionText,
    };
}
"""


def strip_shopee_title(title: str) -> str:
    """Remove Shopee title suffix and leading Mall/Star+ badges."""
    value = clean_whitespace(title)
    value = re.sub(r"\s*\|\s*Shopee Indonesia\s*$", "", value, flags=re.IGNORECASE)
    value = re.sub(r"\s*-\s*Jual\s+.*\|\s*Shopee.*$", "", value, flags=re.IGNORECASE)
    value = re.sub(r"^(?:Shopee\s+)?(?:Mall|Star\+|Star)\s+", "", value, flags=re.IGNORECASE)
    return value.strip()


def shopee_layout_data(page: Page) -> Dict[str, str]:
    """Return the visible Shopee PDP layout fields."""
    if not hasattr(page, "locator"):
        return {}
    try:
        value = page.evaluate(SHOPEE_LAYOUT_JS)
    except PlaywrightError:
        return {}
    if not isinstance(value, dict):
        return {}
    layout: Dict[str, str] = {}
    for key in (
        "title",
        "price_text",
        "sold_text",
        "product_rating",
        "vendor_name",
        "store_rating",
        "image",
    ):
        item = value.get(key)
        if isinstance(item, str):
            layout[key] = clean_whitespace(item)
        else:
            layout[key] = ""
    description = value.get("description")
    if isinstance(description, str):
        layout["description"] = clean_multiline(description)
    else:
        layout["description"] = ""
    return layout


def shopee_description_text(soup: BeautifulSoup, node: Dict[str, Any]) -> str:
    """Return the Shopee product description from DOM or JSON-LD."""
    for heading in soup.find_all(["h2", "h3", "div", "p"]):
        if is_in_footer(heading):
            continue
        text = soup_text(heading)
        if re.fullmatch(r"deskripsi produk", text, re.IGNORECASE):
            container = heading.parent
            for _ in range(4):
                if container is None:
                    break
                candidate = element_multiline_text(container)
                candidate = re.sub(r"^deskripsi produk\s*", "", candidate, flags=re.IGNORECASE).strip()
                if len(candidate) > 40:
                    return candidate
                container = container.parent
    if node:
        desc = node.get("description")
        if isinstance(desc, str) and desc.strip():
            return clean_multiline(desc)
    return ""


def fill_shopee_from_soup(
    fields: Dict[str, str],
    soup: BeautifulSoup,
    node: Dict[str, Any],
    page: Optional[Page] = None,
) -> None:
    """Fill the fields of a Shopee product using visible PDP layout, JSON-LD, and BeautifulSoup."""
    layout: Dict[str, str] = {}
    if page is not None:
        layout = shopee_layout_data(page)

    # 1. Title
    title = strip_shopee_title(layout.get("title", ""))
    if not title:
        for h1 in soup.find_all("h1"):
            if is_in_footer(h1):
                continue
            cand = strip_shopee_title(soup_text(h1))
            if cand and cand.lower() != "shopee":
                title = cand
                break
    if not title and node:
        raw_name = node.get("name")
        if isinstance(raw_name, str):
            title = strip_shopee_title(raw_name)
    if not title:
        title = strip_shopee_title(soup_meta(soup, "og:title"))
    fields["title"] = title

    # 2. Prices (visible PDP price first, fallback to JSON-LD, then filtered generic prices)
    prices: List[str] = []
    if layout.get("price_text"):
        prices.extend(normalize_prices(layout["price_text"]))
    if not prices and node:
        prices.extend(json_ld_prices(node))
    if not prices:
                for selector in SELECTORS["price"]:
                    for element in soup.select(selector):
                        if is_in_footer(element):
                            continue
                        text = text_without_discounts(element)
                        if not text or len(text) > PRICE_TEXT_LIMIT:
                            continue
                        if PRICE_NOISE_PATTERN.search(text):
                            continue
                        prices.extend(normalize_prices(text))
    if not prices:
        prices.extend(find_generic_prices(soup))
    set_price_range(fields, prices)

    # 3. Image
    image = clean_image_url(absolute_url(layout.get("image", "")))
    if not image:
        image = clean_image_url(absolute_url(soup_meta(soup, "og:image")))
    if not image and node:
        image = clean_image_url(json_ld_image(node.get("image")))
    if not image:
        for selector in SELECTORS["image"]:
            element = soup.select_one(selector)
            if element is None:
                continue
            source = element.get("src", "") or element.get("data-src", "")
            if isinstance(source, str) and source.startswith("http"):
                image = clean_image_url(absolute_url(source))
                if image:
                    break
    fields["image"] = image

    # 4. Vendor Name
    vendor = clean_whitespace(layout.get("vendor_name", ""))
    if not vendor and node:
        vendor = json_ld_seller_name(node)
    shop_element = find_shop_element(soup, SELECTORS)
    if not vendor and shop_element is not None:
        vendor = shop_name_of(shop_element)
    fields["vendor"] = vendor

    # 5. Ratings & Sold Count
    fields["product_rating"] = normalize_rating(layout.get("product_rating", ""))
    if not fields["product_rating"] and node:
        fields["product_rating"] = json_ld_rating(node)

    order_index: Dict[int, int] = {}
    for position, element in enumerate(soup.find_all(True)):
        order_index[id(element)] = position
    candidates = find_rating_candidates(soup)
    dom_prod_rating, dom_store_rating = assign_ratings(candidates, shop_element, order_index)
    if not fields["product_rating"]:
        fields["product_rating"] = dom_prod_rating
    fields["store_rating"] = normalize_rating(layout.get("store_rating", "")) or dom_store_rating

    fields["sold_count"] = sold_count_from_text(layout.get("sold_text", ""))
    if not fields["sold_count"]:
        fields["sold_count"] = find_sold_count(soup)

    # 6. Description
    fields["description"] = clean_multiline(layout.get("description", ""))
    if not fields["description"]:
        fields["description"] = shopee_description_text(soup, node)




def extract_fields(soup: BeautifulSoup, page: Page, url: str) -> Dict[str, str]:
    """Extract the PDP fields of a Shopee product page."""
    fields = empty_fields()
    node = soup_json_ld(soup, url)
    fill_shopee_from_soup(fields, soup, node, page)
    return fields
