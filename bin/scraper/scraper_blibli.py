"""Blibli marketplace worker.

Dedicated Blibli (blibli.com) extractor for the product title, min/max price
range, shop name, product/store ratings, sold count, description and image.
"""

from __future__ import annotations

from scraper_common import *  # noqa: F401,F403

MARKETPLACE = "blibli"

READY_SELECTOR = "h1, [class*='product-title'], [data-testid*='product-name' i]"

SELECTORS: Dict[str, Dict[str, Any]] = {
    "ready": READY_SELECTOR,
    "price": [
        "[class*='product-price']",
        "[class*='price']",
        "[data-testid*='price' i]",
    ],
    "image": [
        "img[class*='product']",
        "[class*='product-media'] img",
        "[class*='gallery'] img",
        "img",
    ],
    "vendor": [
        "[class*='merchant']",
        "[class*='seller']",
        "a[href*='/merchant/']",
    ],
}

BLIBLI_LAYOUT_JS = r"""
() => {
    const clean = (value) => (value || '').replace(/\s+/g, ' ').trim();
    const isVisible = (el) => {
        if (!el) return false;
        const style = getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) return false;
        return !(style.display === 'none' || style.visibility === 'hidden');
    };
    const ignored = (el) => {
        for (let node = el; node; node = node.parentElement) {
            const tag = node.tagName;
            if (tag === 'DEL' || tag === 'S') return true;
            const cls = (typeof node.className === 'string' ? node.className : '').toLowerCase();
            if (cls.includes('original') || cls.includes('strike') || cls.includes('line-through')) {
                return true;
            }
        }
        return false;
    };
    const textOf = (el) => clean(el.innerText || el.textContent || '');
    const root = document.querySelector('main') || document.body;

    let title = '';
    const titleEl = root.querySelector('h1') || document.querySelector('h1');
    if (titleEl && isVisible(titleEl)) title = textOf(titleEl);
    if (!title) {
        const meta = document.querySelector('meta[property="og:title"]');
        if (meta) title = clean(meta.getAttribute('content') || '');
    }

    const prices = [];
    for (const el of root.querySelectorAll('div, span, p, b, strong')) {
        if (!isVisible(el) || ignored(el)) continue;
        const text = textOf(el);
        if (!text || text.length > 80 || !/Rp\s?\d/i.test(text)) continue;
        const rect = el.getBoundingClientRect();
        if (rect.top < 0 || rect.top > 1100) continue;
        const cls = (typeof el.className === 'string' ? el.className : '').toLowerCase();
        if (cls.includes('original')) continue;
        prices.push({text, hasPriceClass: cls.includes('price'), size: parseFloat(getComputedStyle(el).fontSize) || 0});
    }
    prices.sort((a, b) => {
        if (a.hasPriceClass !== b.hasPriceClass) return a.hasPriceClass ? -1 : 1;
        return b.size - a.size;
    });
    const priceText = prices.length ? prices[0].text : '';

    let image = '';
    const og = document.querySelector('meta[property="og:image"]');
    if (og) image = clean(og.getAttribute('content') || '');
    if (!image) {
        for (const selector of ['img[class*="product"]', '[class*="gallery"] img']) {
            const img = root.querySelector(selector);
            if (img && isVisible(img)) {
                image = img.currentSrc || img.src || '';
                if (image) break;
            }
        }
    }

    let vendor = '';
    for (const selector of ['[class*="merchant"]', '[class*="seller"]', 'a[href*="/merchant/"]']) {
        for (const el of root.querySelectorAll(selector)) {
            const text = textOf(el);
            if (text && text.length <= 80 && /[a-zA-Z]/.test(text)) {
                vendor = text;
                break;
            }
        }
        if (vendor) break;
    }

    let productRating = '';
    for (const selector of ['[class*="product-rating"]', '[data-testid*="rating" i]', '[class*="rating"]']) {
        for (const el of root.querySelectorAll(selector)) {
            const match = textOf(el).match(/([0-5](?:[.,]\d{1,2})?)/);
            if (match) {
                productRating = match[1];
                break;
            }
        }
        if (productRating) break;
    }

    let storeRating = '';
    for (const selector of ['[class*="merchant-rating"]', '[class*="store-rating"]', '[class*="seller-rating"]']) {
        for (const el of root.querySelectorAll(selector)) {
            const match = textOf(el).match(/([0-5](?:[.,]\d{1,2})?)/);
            if (match) {
                storeRating = match[1];
                break;
            }
        }
        if (storeRating) break;
    }

    let sold = '';
    for (const el of root.querySelectorAll('div, span, p')) {
        const text = textOf(el);
        if (text.length <= 60 && /(?:terjual|sold)/i.test(text)) {
            sold = text;
            break;
        }
    }

    let description = '';
    for (const selector of ['[data-testid*="description" i]', '[class*="description"]', '[class*="product-detail"]']) {
        const el = root.querySelector(selector);
        if (el) {
            description = (el.innerText || el.textContent || '')
                .replace(/\r/g, '')
                .replace(/[ \t]+/g, ' ')
                .replace(/ *\n */g, '\n')
                .trim();
            if (description) break;
        }
    }

    return {
        title,
        price_text: priceText,
        image,
        vendor_name: vendor,
        product_rating: productRating,
        store_rating: storeRating,
        sold_text: sold,
        description,
    };
}
"""


def blibli_layout_data(page: Page) -> Dict[str, str]:
    """Return the visible Blibli PDP layout fields."""
    if not hasattr(page, "locator"):
        return {}
    try:
        value = page.evaluate(BLIBLI_LAYOUT_JS)
    except PlaywrightError:
        return {}
    if not isinstance(value, dict):
        return {}

    layout: Dict[str, str] = {}
    for key in (
        "title",
        "price_text",
        "image",
        "vendor_name",
        "product_rating",
        "store_rating",
        "sold_text",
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


def strip_blibli_title(title: str) -> str:
    """Remove the Blibli title suffix from a product title."""
    value = clean_whitespace(title)
    value = re.sub(r"\s*\|\s*Blibli.*$", "", value, flags=re.IGNORECASE)
    value = re.sub(r"\s*-\s*Blibli.*$", "", value, flags=re.IGNORECASE)
    return value.strip()


def is_original_price_element(element: Any) -> bool:
    """Return True when the element belongs to a struck-through original price."""
    current = element
    while current is not None:
        name = getattr(current, "name", "")
        if name in ("del", "s"):
            return True
        if hasattr(current, "get"):
            classes = current.get("class") or []
            if isinstance(classes, str):
                classes = [classes]
            marker = " ".join(str(item) for item in classes).lower()
            if "original" in marker or "strike" in marker or "line-through" in marker:
                return True
        current = current.parent
    return False


def blibli_prices(soup: BeautifulSoup, node: Dict[str, Any], layout_price: str) -> List[str]:
    """Return the selling prices of a Blibli PDP without original prices."""
    prices: List[str] = []
    if layout_price:
        prices.extend(normalize_prices(layout_price))

    for selector in SELECTORS["price"]:
        for element in soup.select(selector):
            if is_original_price_element(element):
                continue
            text = text_without_discounts(element)
            if not text or len(text) > PRICE_TEXT_LIMIT:
                continue
            if PRICE_NOISE_PATTERN.search(text):
                continue
            prices.extend(normalize_prices(text))

    if not prices:
        prices.extend(json_ld_prices(node))
    return prices


def blibli_description(soup: BeautifulSoup, node: Dict[str, Any]) -> str:
    """Return the Blibli product description."""
    for selector in (
        "[data-testid*='description' i]",
        "[class*='description']",
        "[class*='product-detail']",
    ):
        element = soup.select_one(selector)
        if element is None:
            continue
        text = element_multiline_text(element)
        text = re.sub(r"^deskripsi produk\s*", "", text, flags=re.IGNORECASE).strip()
        if len(text) > 20:
            return text
    if node:
        description = node.get("description")
        if isinstance(description, str) and description.strip():
            return clean_multiline(description)
    return ""


def blibli_store_rating(soup: BeautifulSoup) -> str:
    """Return the merchant rating shown inside the Blibli seller block."""
    for selector in (
        "[class*='merchant-rating']",
        "[class*='store-rating']",
        "[class*='seller-rating']",
    ):
        for element in soup.select(selector):
            value = text_rating(soup_text(element))
            if value:
                return value
            match = RATING_NUMBER_PATTERN.search(soup_text(element))
            if match:
                value = normalize_rating(match.group(1))
                if value:
                    return value
    return ""


def extract_fields(soup: BeautifulSoup, page: Page, url: str) -> Dict[str, str]:
    """Extract the PDP fields of a Blibli product page."""
    fields = empty_fields()
    node = soup_json_ld(soup, url)
    layout: Dict[str, str] = {}
    if page is not None:
        layout = blibli_layout_data(page)

    title = strip_blibli_title(layout.get("title", ""))
    if not title:
        element = soup.find("h1")
        if element is not None:
            title = strip_blibli_title(soup_text(element))
    if not title:
        title = strip_blibli_title(soup_meta(soup, "og:title"))
    if not title and node:
        name = node.get("name")
        if isinstance(name, str):
            title = strip_blibli_title(name)
    fields["title"] = title

    set_price_range(fields, blibli_prices(soup, node, layout.get("price_text", "")))

    image = clean_image_url(absolute_url(layout.get("image", "")))
    if not image:
        image = clean_image_url(soup_meta(soup, "og:image"))
    if not image and node:
        image = clean_image_url(json_ld_image(node.get("image")))
    if not image:
        for selector in SELECTORS["image"]:
            element = soup.select_one(selector)
            if element is None:
                continue
            source = element.get("src", "") or element.get("data-src", "")
            if isinstance(source, str) and source:
                image = clean_image_url(absolute_url(source))
                if image:
                    break
    fields["image"] = image

    vendor = clean_whitespace(layout.get("vendor_name", ""))
    if not vendor:
        shop_element = find_shop_element(soup, SELECTORS)
        if shop_element is not None:
            vendor = shop_name_of(shop_element)
    if not vendor and node:
        vendor = json_ld_seller_name(node)
    fields["vendor"] = vendor

    fields["product_rating"] = normalize_rating(layout.get("product_rating", ""))
    if not fields["product_rating"] and node:
        fields["product_rating"] = json_ld_rating(node)
    if not fields["product_rating"]:
        order_index: Dict[int, int] = {}
        for position, element in enumerate(soup.find_all(True)):
            order_index[id(element)] = position
        shop_element = find_shop_element(soup, SELECTORS)
        candidates = find_rating_candidates(soup)
        product_rating, _store_rating = assign_ratings(candidates, shop_element, order_index)
        fields["product_rating"] = product_rating

    fields["store_rating"] = normalize_rating(layout.get("store_rating", ""))
    if not fields["store_rating"]:
        fields["store_rating"] = blibli_store_rating(soup)

    fields["sold_count"] = sold_count_from_text(layout.get("sold_text", ""))
    if not fields["sold_count"]:
        fields["sold_count"] = find_sold_count(soup)

    fields["description"] = clean_multiline(layout.get("description", ""))
    if not fields["description"]:
        fields["description"] = blibli_description(soup, node)

    return fields
