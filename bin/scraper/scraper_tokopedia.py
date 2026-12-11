"""Tokopedia marketplace worker.

Holds every Tokopedia specific DOM/layout script, hydration cache parser,
variant chip clicker and PDP extractor.
"""

from __future__ import annotations

from scraper_common import *  # noqa: F401,F403

MARKETPLACE = "tokopedia"

READY_SELECTOR = "h1[data-testid='lblPDPDetailProductName'], [data-testid='product-title'], h1"

TOKOPEDIA_PRICE_SELECTOR = "[data-testid='lblPDPDetailProductPrice']"
TOKOPEDIA_MAIN_IMAGE_SELECTOR = "[data-testid='PDPMainImage'] img"
TOKOPEDIA_SHOP_RATING_SELECTOR = "[data-testid='lblPDPShopRating']"
TOKOPEDIA_SHOP_NAME_SELECTORS: Tuple[str, ...] = (
    "[data-testid='llbPDPFooterShopName']",
    "[data-testid='lblPDPShopName']",
)
TOKOPEDIA_PDP_CONTAINER_SELECTORS: Tuple[str, ...] = (
    "[data-testid='pdpProductDetail']",
    "[data-testid='PDPDetail']",
    "[data-testid='pdp-detail']",
    "[data-testid='productDetail']",
)
TOKOPEDIA_IGNORED_CONTAINER_SELECTORS: Tuple[str, ...] = (
    "[data-testid*='Recom' i]",
    "[class*='carousel' i]",
    "[class*='recommend' i]",
    "[class*='related' i]",
)
TOKOPEDIA_VARIANT_PICKER_SELECTORS: Tuple[str, ...] = (
    "#pdp_comp-variant_select",
    "[data-testid='pdpVariantContainer']",
    "[data-testid='pdpVariantPicker']",
    "[data-testid='pdpVariant']",
)
TOKOPEDIA_VARIANT_ITEM_SELECTOR = "button, [role='button'], a, [data-testid*='chip' i]"
TOKOPEDIA_CACHE_PRICE_KEYS: Tuple[str, ...] = (
    "price",
    "priceFormatted",
    "priceText",
    "priceValue",
    "priceFmt",
    "priceAmount",
    "priceNumber",
    "priceMin",
    "priceMax",
    "priceRange",
    "lowPrice",
    "highPrice",
    "minPrice",
    "maxPrice",
    "discountPrice",
    "finalPrice",
    "sellingPrice",
)


TOKOPEDIA_LAYOUT_JS = r"""
(vendorName) => {
    const clean = (value) => (value || '').replace(/\s+/g, ' ').trim();
    const excludedTags = new Set(['NAV', 'HEADER', 'FOOTER']);
    const excludedMarkers = ['recom', 'carousel', 'recommend', 'related', 'modal', 'dialog', 'drawer', 'popup', 'overlay', 'toast'];
    const isExcluded = (el) => {
        for (let node = el; node; node = node.parentElement) {
            if (excludedTags.has(node.tagName)) {
                return true;
            }
            const cls = (typeof node.className === 'string' ? node.className : '').toLowerCase();
            const testid = (node.getAttribute('data-testid') || '').toLowerCase();
            const role = (node.getAttribute('role') || '').toLowerCase();
            const aria = (node.getAttribute('aria-modal') || '').toLowerCase();
            const marker = cls + ' ' + testid + ' ' + role;
            if (excludedMarkers.some((part) => marker.includes(part))) {
                return true;
            }
            if (role === 'dialog' || aria === 'true') {
                return true;
            }
        }
        return false;
    };
    const isVisible = (el) => {
        const style = getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) {
            return false;
        }
        if (style.display === 'none' || style.visibility === 'hidden' || parseFloat(style.opacity || '1') === 0) {
            return false;
        }
        return true;
    };
    const cleanMultiline = (value) => {
        return (value || '')
            .replace(/\r/g, '')
            .replace(/[ \t]+/g, ' ')
            .replace(/ *\n */g, '\n')
            .replace(/\n{3,}/g, '\n\n')
            .trim();
    };
    const findDirect = (selectors) => {
        for (const selector of selectors) {
            const nodes = Array.from(document.querySelectorAll(selector));
            for (const node of nodes) {
                if (isVisible(node)) {
                    return node;
                }
            }
            if (nodes.length) {
                return nodes[0];
            }
        }
        return null;
    };
    const textOf = (el) => {
        if (!el) {
            return '';
        }
        return clean(el.innerText || el.textContent || '');
    };
    const imageOf = (el) => {
        if (!el) {
            return '';
        }
        return el.currentSrc || el.src || el.getAttribute('data-src') || '';
    };
    const root = document.querySelector('main') || document.body;
    const directTitleEl = findDirect([
        '[data-testid="lblPDPDetailProductName"]',
        '#pdp_comp-product_content h1',
    ]);
    const directPriceEl = findDirect([
        '[data-testid="lblPDPDetailProductPrice"]',
        '[data-testid="pdpProductPrice"]',
    ]);
    const directSoldEl = findDirect([
        '[data-testid="lblPDPDetailProductSoldCounter"]',
    ]);
    const directRatingEl = findDirect([
        '[data-testid="lblPDPDetailProductRatingNumber"]',
    ]);
    const directVendorEl = findDirect([
        '[data-testid="llbPDPFooterShopName"] h2',
        '[data-testid="llbPDPFooterShopName"]',
    ]);
    const directImageMeta = document.querySelector('meta[property="og:image"]');
    const directMediaImage = findDirect([
        '#pdp_comp-product_media img[src*="tokopedia-static.net"]',
    ]);
    const directDescriptionEl = findDirect([
        '[data-testid="lblPDPDescriptionProduk"]',
    ]);
    const ratingMeta = document.querySelector('meta[itemprop="ratingValue"]');
    let heading = null;
    let titleSource = 'heading';
    if (directTitleEl) {
        const text = textOf(directTitleEl);
        if (text) {
            const rect = directTitleEl.getBoundingClientRect();
            heading = {
                el: directTitleEl,
                text,
                tag: directTitleEl.tagName,
                fontSize: parseFloat(getComputedStyle(directTitleEl).fontSize) || 0,
                top: rect.top,
                left: rect.left,
                width: rect.width,
                height: rect.height,
            };
            titleSource = 'pdp';
            directTitleEl.setAttribute('data-scraper-heading', '1');
        }
    }
    if (!heading) {
        const headingNodes = [];
        for (const el of root.querySelectorAll('h1, h2, h3, [role="heading"]')) {
            if (!isVisible(el) || isExcluded(el)) {
                continue;
            }
            const text = clean(el.innerText || el.textContent || '');
            if (!text || text.length < 3 || text.length > 400) {
                continue;
            }
            const lowered = text.toLowerCase();
            if (vendorName && lowered === vendorName.toLowerCase()) {
                continue;
            }
            if (lowered.includes('lainnya di toko ini') || lowered === 'produk lainnya' || lowered === 'rekomendasi') {
                continue;
            }
            const style = getComputedStyle(el);
            const rect = el.getBoundingClientRect();
            headingNodes.push({
                el,
                text,
                tag: el.tagName,
                fontSize: parseFloat(style.fontSize) || 0,
                top: rect.top,
                left: rect.left,
                width: rect.width,
                height: rect.height,
            });
        }
        headingNodes.sort((a, b) => {
            const aH1 = a.tag === 'H1' ? 0 : 1;
            const bH1 = b.tag === 'H1' ? 0 : 1;
            if (aH1 !== bH1) {
                return aH1 - bH1;
            }
            if (b.fontSize !== a.fontSize) {
                return b.fontSize - a.fontSize;
            }
            return a.top - b.top;
        });
        for (const node of headingNodes) {
            if (node.tag === 'H1' && node.top < 900) {
                heading = node;
                break;
            }
        }
        if (!heading) {
            for (const node of headingNodes) {
                if (node.fontSize >= 18 && node.top < 900) {
                    heading = node;
                    break;
                }
            }
        }
        if (!heading && headingNodes.length) {
            heading = headingNodes[0];
        }
        if (heading) {
            heading.el.setAttribute('data-scraper-heading', '1');
        }
    }
    const headingTop = heading ? heading.top : 0;

    let priceNode = null;
    if (directPriceEl) {
        const text = textOf(directPriceEl);
        if (text) {
            priceNode = {el: directPriceEl, text};
            directPriceEl.setAttribute('data-scraper-price', '1');
        }
    }
    if (!priceNode) {
        const priceNodes = [];
        for (const el of root.querySelectorAll('*')) {
            if (!isVisible(el) || isExcluded(el)) {
                continue;
            }
            if (el.closest('del, s, [style*="line-through"]')) {
                continue;
            }
            const style = getComputedStyle(el);
            if ((style.textDecorationLine || '').includes('line-through')) {
                continue;
            }
            const text = clean(el.innerText || el.textContent || '');
            if (!text || text.length > 80) {
                continue;
            }
            if (!/Rp\s?\d/i.test(text)) {
                continue;
            }
            if (/harga sebelum diskon|sebelum diskon|original price/i.test(text)) {
                continue;
            }
            const rect = el.getBoundingClientRect();
            if (rect.top < 0 || rect.top > 900) {
                continue;
            }
            const cls = (typeof el.className === 'string' ? el.className : '').toLowerCase();
            const testid = (el.getAttribute('data-testid') || '').toLowerCase();
            const score = (testid.includes('price') || cls.includes('price')) ? 0 : 1;
            priceNodes.push({
                el,
                text,
                top: rect.top,
                left: rect.left,
                score,
                length: text.length,
                distance: Math.abs(rect.top - headingTop),
            });
        }
        priceNodes.sort((a, b) => {
            if (a.score !== b.score) {
                return a.score - b.score;
            }
            if (a.distance !== b.distance) {
                return a.distance - b.distance;
            }
            if (a.length !== b.length) {
                return a.length - b.length;
            }
            return a.top - b.top;
        });
        priceNode = priceNodes.length ? priceNodes[0] : null;
        if (priceNode) {
            priceNode.el.setAttribute('data-scraper-price', '1');
        }
    }

    let ratingText = '';
    if (directRatingEl) {
        const text = textOf(directRatingEl);
        if (text) {
            ratingText = text;
            directRatingEl.setAttribute('data-scraper-rating', '1');
        }
    }
    if (!ratingText && ratingMeta) {
        const content = (ratingMeta.getAttribute('content') || '').trim();
        if (content) {
            ratingText = content;
        }
    }
    let ratingEl = null;
    if (!ratingText && heading && priceNode) {
        const all = Array.from(root.querySelectorAll('*'));
        const start = all.indexOf(heading.el);
        const end = all.indexOf(priceNode.el);
        if (start >= 0 && end > start) {
            for (let index = start + 1; index < end; index++) {
                const el = all[index];
                if (!isVisible(el) || isExcluded(el)) {
                    continue;
                }
                if (el.closest('del, s')) {
                    continue;
                }
                const text = clean(el.innerText || el.textContent || '');
                if (!text || text.length > 120) {
                    continue;
                }
                const cls = (typeof el.className === 'string' ? el.className : '').toLowerCase();
                const testid = (el.getAttribute('data-testid') || '').toLowerCase();
                const aria = (el.getAttribute('aria-label') || '').toLowerCase();
                const title = (el.getAttribute('title') || '').toLowerCase();
                const marker = cls + ' ' + testid + ' ' + aria + ' ' + title;
                if (!/(rating|bintang|star|ulasan)/.test(marker)) {
                    continue;
                }
                if (/(?:^|\s)([0-5](?:[.,]\d{1,2})?)(?:\s|$)/.test(text)) {
                    ratingEl = el;
                    ratingText = text;
                    break;
                }
            }
        }
    }
    if (ratingEl) {
        ratingEl.setAttribute('data-scraper-rating', '1');
    }

    let imageSrc = '';
    if (directImageMeta) {
        const content = (directImageMeta.getAttribute('content') || '').trim();
        if (content) {
            imageSrc = content;
        }
    }
    if (!imageSrc && directMediaImage) {
        const src = imageOf(directMediaImage);
        if (src) {
            imageSrc = src;
            directMediaImage.setAttribute('data-scraper-image', '1');
        }
    }
    if (!imageSrc) {
        const imageNodes = [];
        for (const el of root.querySelectorAll('img')) {
            if (!isVisible(el) || isExcluded(el)) {
                continue;
            }
            const rect = el.getBoundingClientRect();
            if (rect.width < 250 || rect.height < 200) {
                continue;
            }
            if (rect.top < 0 || rect.top > 800) {
                continue;
            }
            if (rect.left > 900) {
                continue;
            }
            const src = el.currentSrc || el.src || el.getAttribute('data-src') || '';
            if (!src) {
                continue;
            }
            if (!/(tokopedia-static\.net|ttwstatic\.com)/i.test(src)) {
                continue;
            }
            if (/(logo|icon|badge|avatar|sprite)/i.test(src)) {
                continue;
            }
            imageNodes.push({el, src, area: rect.width * rect.height, top: rect.top, left: rect.left});
        }
        imageNodes.sort((a, b) => b.area - a.area);
        const imageNode = imageNodes.length ? imageNodes[0] : null;
        if (imageNode) {
            imageSrc = imageNode.src;
            imageNode.el.setAttribute('data-scraper-image', '1');
        }
    }

    let soldText = '';
    if (directSoldEl) {
        soldText = textOf(directSoldEl);
    }

    let vendorText = '';
    if (directVendorEl) {
        vendorText = textOf(directVendorEl);
    }

    let storeRatingText = '';
    const credibility = document.querySelector('#pdp_comp-shop_credibility');
    if (credibility) {
        const star = credibility.querySelector('img[src*="action-star"]');
        let target = credibility.querySelector('p');
        if (star && star.parentElement && star.parentElement.parentElement) {
            target = star.parentElement.parentElement;
        }
        if (!target) {
            target = credibility;
        }
        const text = clean(target.innerText || target.textContent || '');
        const match = text.match(/(?:^|\s)([0-5](?:[.,]\d{1,2})?)(?:\s|$)/);
        if (match) {
            storeRatingText = match[1];
        }
    }

    let descriptionText = '';
    if (directDescriptionEl) {
        descriptionText = cleanMultiline(directDescriptionEl.innerText || directDescriptionEl.textContent || '');
    }

    return {
        title: heading ? heading.text : '',
        title_source: titleSource,
        price_text: priceNode ? priceNode.text : '',
        sold_text: soldText,
        product_rating: ratingText,
        vendor_name: vendorText,
        store_rating: storeRatingText,
        image: imageSrc,
        description: descriptionText,
    };
}
"""


TOKOPEDIA_PRICE_JS = r"""
() => {
    const clean = (value) => (value || '').replace(/\s+/g, ' ').trim();
    const visible = (el) => {
        const style = getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        if (rect.width <= 0 || rect.height <= 0) {
            return false;
        }
        if (style.display === 'none' || style.visibility === 'hidden' || parseFloat(style.opacity || '1') === 0) {
            return false;
        }
        return true;
    };
    const excludedMarkers = ['recom', 'carousel', 'recommend', 'related', 'modal', 'dialog', 'drawer', 'popup', 'overlay', 'toast'];
    const isExcluded = (el) => {
        for (let node = el; node; node = node.parentElement) {
            const cls = (typeof node.className === 'string' ? node.className : '').toLowerCase();
            const testid = (node.getAttribute('data-testid') || '').toLowerCase();
            const role = (node.getAttribute('role') || '').toLowerCase();
            const marker = cls + ' ' + testid + ' ' + role;
            if (excludedMarkers.some((part) => marker.includes(part))) {
                return true;
            }
            if (role === 'dialog' || (node.getAttribute('aria-modal') || '').toLowerCase() === 'true') {
                return true;
            }
        }
        return false;
    };
    const heading = document.querySelector('[data-scraper-heading]');
    const headingTop = heading ? heading.getBoundingClientRect().top : 0;
    const root = document.querySelector('main') || document.body;
    let best = null;
    for (const el of root.querySelectorAll('*')) {
        if (!visible(el) || isExcluded(el)) {
            continue;
        }
        if (el.closest('del, s, [style*="line-through"]')) {
            continue;
        }
        const style = getComputedStyle(el);
        if ((style.textDecorationLine || '').includes('line-through')) {
            continue;
        }
        const text = clean(el.innerText || el.textContent || '');
        if (!text || text.length > 80) {
            continue;
        }
        if (!/Rp\s?\d/i.test(text)) {
            continue;
        }
        if (/harga sebelum diskon|sebelum diskon|original price/i.test(text)) {
            continue;
        }
        const rect = el.getBoundingClientRect();
        if (rect.top < 0 || rect.top > 900) {
            continue;
        }
        const distance = Math.abs(rect.top - headingTop);
        if (!best || distance < best.distance || (distance === best.distance && text.length < best.length)) {
            best = {el, text, distance, length: text.length};
        }
    }
    if (best) {
        best.el.setAttribute('data-scraper-price', '1');
        return best.text;
    }
    return '';
}
"""


def tokopedia_shop_slug(url: str) -> str:
    """Return the shop slug of a Tokopedia product URL path."""
    segments = url_path_segments(url)
    if len(segments) >= 2:
        return segments[0].lower()
    return ""


def format_shop_slug(slug: str) -> str:
    """Turn a shop slug into a readable shop name."""
    value = slug.replace("-", " ").replace("_", " ")
    return clean_whitespace(value).title()


def tokopedia_script_payloads(soup: BeautifulSoup) -> List[Any]:
    """Return the JSON hydration payloads embedded in Tokopedia script tags."""
    payloads: List[Any] = []
    markers = ("__NEXT_DATA__", "__INITIAL_STATE__", "RENDER_DATA")
    for script in soup.find_all("script"):
        script_id = script.get("id")
        script_type = script.get("type")
        text = script.string or script.get_text() or ""
        if not text.strip():
            continue
        is_marked = False
        if isinstance(script_id, str):
            for marker in markers:
                if marker.lower() in script_id.lower():
                    is_marked = True
        if not is_marked:
            for marker in markers:
                if marker in text:
                    is_marked = True
                    break
        if not is_marked:
            continue

        candidates: List[str] = []
        stripped = text.strip()
        if isinstance(script_type, str) and "json" in script_type.lower():
            candidates.append(stripped)
        if "=" in stripped:
            assignment = stripped.split("=", 1)[1].strip().rstrip(";").strip()
            candidates.append(assignment)
            if "RENDER_DATA" in stripped:
                candidates.append(unquote(assignment.strip().strip("\"'")))
        for candidate in candidates:
            if not candidate:
                continue
            payload: Any = None
            try:
                payload = json.loads(candidate)
            except (ValueError, TypeError):
                start = candidate.find("{")
                end = candidate.rfind("}")
                if start < 0 or end <= start:
                    start = candidate.find("[")
                    end = candidate.rfind("]")
                if start < 0 or end <= start:
                    continue
                try:
                    payload = json.loads(candidate[start:end + 1])
                except (ValueError, TypeError):
                    continue
            if isinstance(payload, str):
                try:
                    payload = json.loads(payload)
                except (ValueError, TypeError):
                    pass
            if payload:
                payloads.append(payload)
    return payloads


def is_product_payload(payload: Dict[str, Any]) -> bool:
    """Return True when a cache object looks like a product."""
    node_type = payload.get("@type")
    if isinstance(node_type, list):
        types = [str(value).lower() for value in node_type]
    else:
        types = [str(node_type).lower()]
    for value in types:
        if value == "product" or value.endswith("/product"):
            return True

    has_name = False
    for key in ("productName", "product_name", "productTitle", "name", "title"):
        if key in payload:
            has_name = True
            break
    has_price = False
    for key in (
        "price",
        "priceFormatted",
        "priceText",
        "priceValue",
        "priceMin",
        "priceMax",
        "priceRange",
        "lowPrice",
        "highPrice",
        "minPrice",
        "maxPrice",
        "discountPrice",
        "finalPrice",
        "sellingPrice",
    ):
        if key in payload:
            has_price = True
            break
    has_id = False
    for key in ("productID", "productId", "product_id", "sku", "id", "url", "productUrl", "productURL"):
        if key in payload:
            has_id = True
            break
    return has_name and (has_price or has_id)


def find_product_payloads(payload: Any) -> List[Dict[str, Any]]:
    """Return every product-like object inside a cache payload."""
    products: List[Dict[str, Any]] = []
    if isinstance(payload, dict):
        if is_product_payload(payload):
            products.append(payload)
        for value in payload.values():
            products.extend(find_product_payloads(value))
    elif isinstance(payload, list):
        for item in payload:
            products.extend(find_product_payloads(item))
    return products


def product_payload_matches_page(product: Dict[str, Any], keys: List[str]) -> bool:
    """Return True when a cache product object points at the current page."""
    values: List[str] = []
    for key in (
        "url",
        "productUrl",
        "productURL",
        "webUrl",
        "slug",
        "productSlug",
        "productID",
        "productId",
        "product_id",
        "sku",
        "id",
    ):
        value = product.get(key)
        if isinstance(value, (str, int, float)):
            values.append(str(value).lower())
        elif isinstance(value, dict):
            for subkey in ("value", "@id", "url", "slug", "id"):
                subvalue = value.get(subkey)
                if isinstance(subvalue, (str, int, float)):
                    values.append(str(subvalue).lower())
    for key in keys:
        for value in values:
            if key in value:
                return True
    return False


def product_payload_name(product: Dict[str, Any]) -> str:
    """Return the product name of a cache product object."""
    for key in ("productName", "product_name", "productTitle", "name", "title"):
        value = product.get(key)
        if isinstance(value, str) and value.strip():
            return strip_tokopedia_title(value)
    return ""


def find_tokopedia_cache_product(
    payload: Any,
    url: str,
    canonical_title: str = "",
) -> Dict[str, Any]:
    """Return the primary Tokopedia product object of the page cache, or an empty dict."""
    keys = tokopedia_page_keys(url)
    for product in find_product_payloads(payload):
        if keys and product_payload_matches_page(product, keys):
            return product
        name = product_payload_name(product)
        if name and tokopedia_title_matches(name, url, canonical_title):
            return product
    return {}


def element_ignored_marker(element: Any) -> bool:
    """Return True when an element itself is a recommendation/carousel container."""
    values: List[str] = []
    for attribute in ("data-testid", "class", "id"):
        value = element.get(attribute)
        if isinstance(value, list):
            for item in value:
                values.append(str(item))
        elif isinstance(value, str):
            values.append(value)
    text = " ".join(values).lower()
    for marker in ("recom", "carousel", "recommend", "related"):
        if marker in text:
            return True
    return False


def is_ignored_tokopedia_element(element: Any) -> bool:
    """Return True when an element is inside a recommendation/carousel block."""
    current = element
    while current is not None:
        if element_ignored_marker(current):
            return True
        current = current.parent
    return False


def is_excluded_tokopedia_heading(element: Any) -> bool:
    """Return True when a heading belongs to navigation, a modal or a carousel."""
    current = element
    while current is not None:
        name = getattr(current, "name", "")
        if name in ("nav", "header", "footer"):
            return True
        values: List[str] = []
        for attribute in ("data-testid", "class", "id", "role"):
            value = current.get(attribute)
            if isinstance(value, list):
                for item in value:
                    values.append(str(item))
            elif isinstance(value, str):
                values.append(value)
        text = " ".join(values).lower()
        for marker in ("modal", "dialog", "drawer", "popup", "overlay", "toast"):
            if marker in text:
                return True
        current = current.parent
    return is_ignored_tokopedia_element(element)


def select_tokopedia_element(scope: Any, selector: str) -> Any:
    """Return the first matching element that is not in a recommendation block."""
    for element in scope.select(selector):
        if not is_ignored_tokopedia_element(element):
            return element
    return None


def tokopedia_pdp_container(soup: BeautifulSoup) -> Any:
    """Return the main Tokopedia PDP container, or None."""
    for selector in TOKOPEDIA_PDP_CONTAINER_SELECTORS:
        element = select_tokopedia_element(soup, selector)
        if element is not None:
            return element
    price = select_tokopedia_element(soup, TOKOPEDIA_PRICE_SELECTOR)
    if price is not None:
        for parent in price.parents:
            if getattr(parent, "name", "") == "main":
                return parent
    main = soup.find("main")
    if main is not None:
        return main
    return None


def tokopedia_variant_scope(soup: BeautifulSoup, price_element: Any) -> Any:
    """Return the smallest PDP container that holds the price and variant options."""
    if price_element is None:
        return tokopedia_pdp_container(soup)
    current = price_element.parent
    for _ in range(6):
        if current is None:
            break
        if is_ignored_tokopedia_element(current):
            break
        for selector in TOKOPEDIA_VARIANT_PICKER_SELECTORS:
            if select_tokopedia_element(current, selector) is not None:
                return current
        if getattr(current, "name", "") == "main":
            break
        current = current.parent
    return tokopedia_pdp_container(soup)


def is_unavailable_variant_item(element: Any) -> bool:
    """Return True when a variant option is disabled or out of stock."""
    if element.has_attr("disabled"):
        return True
    for attribute in ("aria-disabled", "data-disabled"):
        value = element.get(attribute)
        if isinstance(value, str) and value.lower() in ("true", "1", "yes"):
            return True
    for attribute in ("data-status", "data-stock"):
        value = element.get(attribute)
        if not isinstance(value, str):
            continue
        lowered = value.lower()
        for marker in (
            "disabled",
            "outofstock",
            "out-of-stock",
            "soldout",
            "sold-out",
            "unavailable",
            "habis",
        ):
            if marker in lowered:
                return True
    classes = element.get("class") or []
    if isinstance(classes, str):
        classes = [classes]
    class_text = " ".join(str(item) for item in classes).lower()
    for marker in ("disabled", "unavailable", "outofstock", "out-of-stock", "soldout", "sold-out", "habis"):
        if marker in class_text:
            return True
    aria_label = element.get("aria-label")
    if isinstance(aria_label, str):
        lowered = aria_label.lower()
        for marker in ("habis", "out of stock", "unavailable"):
            if marker in lowered:
                return True
    return False


def tokopedia_cache_prices(cache_product: Dict[str, Any]) -> List[str]:
    """Return the top-level selling prices of the primary Tokopedia cache product."""
    prices: List[str] = []
    if not cache_product:
        return prices

    def append_price(value: Any, depth: int = 0) -> None:
        if depth > 2:
            return
        if isinstance(value, str):
            prices.extend(normalize_prices(value))
        elif isinstance(value, bool):
            return
        elif isinstance(value, (int, float)):
            price = price_from_value(value)
            if price:
                prices.append(price)
        elif isinstance(value, dict):
            for key, item in value.items():
                lowered = key.lower()
                if any(bad in lowered for bad in ("original", "before", "slash", "recom", "related", "bundle")):
                    continue
                if key in TOKOPEDIA_CACHE_PRICE_KEYS:
                    append_price(item, depth + 1)

    for key in TOKOPEDIA_CACHE_PRICE_KEYS:
        if key in cache_product:
            append_price(cache_product[key], depth=0)
    return prices


def tokopedia_prices(
    soup: BeautifulSoup,
    node: Dict[str, Any],
    cache_product: Dict[str, Any],
    page: Optional[Page] = None,
    layout_price: str = "",
    heading_element: Any = None,
    price_element: Any = None,
) -> List[str]:
    """Return only the selling prices of the main Tokopedia PDP."""
    prices: List[str] = []
    if layout_price:
        prices.extend(normalize_prices(layout_price))
    if price_element is None:
        price_element = find_tokopedia_price_element(soup, heading_element)
    if price_element is not None:
        prices.extend(normalize_prices(text_without_discounts(price_element)))

    scope = tokopedia_variant_scope(soup, price_element)
    if scope is None:
        scope = soup
    for picker in scope.select(", ".join(TOKOPEDIA_VARIANT_PICKER_SELECTORS)):
        if is_ignored_tokopedia_element(picker):
            continue
        for item in picker.select(TOKOPEDIA_VARIANT_ITEM_SELECTOR):
            if is_ignored_tokopedia_element(item):
                continue
            if is_unavailable_variant_item(item):
                continue
            text = text_without_discounts(item)
            prices.extend(strict_prices_from_text(text))

    if page is not None:
        prices.extend(tokopedia_variant_click_prices(page))

    # Only fall back to JSON-LD / page cache if DOM & variant extraction found nothing
    if not prices and node:
        prices.extend(json_ld_prices(node))

    if not prices:
        prices.extend(tokopedia_cache_prices(cache_product))
    return prices


def tokopedia_canonical_title(soup: BeautifulSoup, page: Page, url: str) -> str:
    """Return the canonical page title of the Tokopedia product."""
    candidates: List[str] = []
    try:
        page_title = clean_whitespace(page.title())
        if page_title:
            candidates.append(strip_tokopedia_title(page_title))
    except PlaywrightError:
        pass
    og_title = soup_meta(soup, "og:title")
    if og_title:
        stripped = strip_tokopedia_title(og_title)
        if stripped and stripped not in candidates:
            candidates.append(stripped)
    for candidate in candidates:
        if tokopedia_title_matches(candidate, url, ""):
            return candidate
    if not tokopedia_slug_tokens(url) and candidates:
        return candidates[0]
    return ""


def find_tokopedia_heading_element(
    soup: BeautifulSoup,
    url: str,
    canonical_title: str,
    vendor_name: str = "",
) -> Any:
    """Return the matching primary Tokopedia h1 element, or None."""
    for selector in ("[data-testid='lblPDPDetailProductName']", "#pdp_comp-product_content h1"):
        direct = select_tokopedia_element(soup, selector)
        if direct is None or is_excluded_tokopedia_heading(direct):
            continue
        candidate = strip_tokopedia_title(soup_text(direct))
        if candidate:
            return direct
    exact: List[Any] = []
    others: List[Any] = []
    for heading in soup.find_all("h1"):
        if is_excluded_tokopedia_heading(heading):
            continue
        testid = heading.get("data-testid")
        if isinstance(testid, str) and testid.lower() == "lblpdpdetailproductname":
            exact.append(heading)
        else:
            others.append(heading)
    for heading in exact + others:
        candidate = strip_tokopedia_title(soup_text(heading))
        if not candidate:
            continue
        if vendor_name:
            lowered = candidate.lower()
            vendor_lowered = vendor_name.lower()
            if lowered == vendor_lowered or lowered in vendor_lowered:
                continue
        if tokopedia_title_matches(candidate, url, canonical_title):
            return heading
    return None


def tokopedia_heading_title(
    soup: BeautifulSoup,
    url: str,
    canonical_title: str,
    vendor_name: str = "",
) -> str:
    """Return the matching Tokopedia h1 title, or an empty string."""
    heading = find_tokopedia_heading_element(soup, url, canonical_title, vendor_name)
    if heading is None:
        return ""
    return strip_tokopedia_title(soup_text(heading))


def find_tokopedia_price_element(soup: BeautifulSoup, heading_element: Any) -> Any:
    """Return the main price element near the primary Tokopedia heading."""
    if heading_element is not None:
        for testid in ("lblPDPDetailProductPrice", "pdpProductPrice"):
            for element in heading_element.find_all_next(attrs={"data-testid": testid}):
                if not is_ignored_tokopedia_element(element):
                    return element
    for selector in (TOKOPEDIA_PRICE_SELECTOR, "[data-testid='pdpProductPrice']"):
        price_element = select_tokopedia_element(soup, selector)
        if price_element is not None:
            return price_element
    if heading_element is None:
        return None
    for element in heading_element.next_elements:
        if getattr(element, "name", None) is None:
            continue
        if getattr(element, "name", "") in ("script", "style", "svg", "path", "img"):
            continue
        if is_ignored_tokopedia_element(element):
            continue
        text = text_without_discounts(element)
        if not text or len(text) > 80:
            continue
        lowered = text.lower()
        if "sebelum diskon" in lowered or "original price" in lowered:
            continue
        if not re.search(r"(?:Rp|IDR)\s*\d", text, re.IGNORECASE):
            continue
        return element
    return None


def tokopedia_product_rating_between(soup: BeautifulSoup, heading_element: Any, price_element: Any) -> str:
    """Return the product rating located between the heading and the price."""
    if heading_element is None or price_element is None:
        return ""
    for element in heading_element.next_elements:
        if element is price_element:
            break
        if getattr(element, "name", None) is None:
            continue
        if getattr(element, "name", "") in ("script", "style", "svg", "path", "img"):
            continue
        if is_ignored_tokopedia_element(element):
            continue
        text = soup_text(element)
        if not text or len(text) > RATING_TEXT_LIMIT:
            continue
        values: List[str] = []
        for attribute in ("data-testid", "class", "id", "aria-label", "title", "data-rating"):
            value = element.get(attribute)
            if isinstance(value, list):
                for item in value:
                    values.append(str(item))
            elif isinstance(value, str):
                values.append(value)
        marker = " ".join(values).lower()
        if not any(part in marker for part in ("rating", "bintang", "star", "ulasan")):
            bare = bare_rating(text)
            if bare:
                return bare
            continue
        rating = element_rating(element)
        if rating:
            return rating
        rating = text_rating(text)
        if rating:
            return rating
        match = RATING_NUMBER_PATTERN.search(text)
        if match:
            return normalize_rating(match.group(1))
    return ""


def normalize_tokopedia_layout_rating(text: str) -> str:
    """Return a rating from the layout rating text, or an empty string."""
    value = text_rating(text)
    if value:
        return value
    value = bare_rating(text)
    if value:
        return value
    match = RATING_NUMBER_PATTERN.search(text)
    if not match:
        return ""
    return normalize_rating(match.group(1))


def tokopedia_layout_data(page: Page, vendor_name: str = "") -> Dict[str, str]:
    """Return the visible Tokopedia PDP layout fields."""
    if not hasattr(page, "locator"):
        return {}
    try:
        value = page.evaluate(TOKOPEDIA_LAYOUT_JS, vendor_name)
    except PlaywrightError:
        return {}
    if not isinstance(value, dict):
        return {}
    layout: Dict[str, str] = {}
    for key in (
        "title",
        "title_source",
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
    layout["price"] = layout["price_text"]
    layout["rating"] = layout["product_rating"]
    return layout


def tokopedia_current_price_text(page: Page) -> str:
    """Return the main Tokopedia price text after a variant click."""
    if not hasattr(page, "locator"):
        return ""
    for selector in ("[data-scraper-price]", TOKOPEDIA_PRICE_SELECTOR, "[data-testid='pdpProductPrice']"):
        try:
            locator = page.locator(selector).first
            if locator.count() == 0:
                continue
            text = clean_whitespace(locator.inner_text(timeout=2000))
            if text:
                return text
        except PlaywrightError:
            continue
    try:
        text = page.evaluate(TOKOPEDIA_PRICE_JS)
    except PlaywrightError:
        text = ""
    if isinstance(text, str):
        return clean_whitespace(text)
    return ""


def tokopedia_variant_click_prices(page: Page) -> List[str]:
    """Click active Tokopedia variant chips inside the official variant container."""
    if not hasattr(page, "locator"):
        return []
    prices: List[str] = []
    try:
        root = page.locator(
            "#pdp_comp-variant_select, [data-testid='pdpVariantContainer'], [data-testid='pdpVariantPicker']"
        ).first
        if root.count() == 0:
            return prices
        chips = root.locator("button, [role='button'], [data-testid*='chip' i]")
        total = min(chips.count(), 30)
    except PlaywrightError:
        return prices

    seen: List[str] = []
    for index in range(total):
        chip = chips.nth(index)
        try:
            if not chip.is_visible() or chip.is_disabled():
                continue
            text = clean_whitespace(chip.inner_text(timeout=2000))
            if not text or len(text) > 80 or text in seen:
                continue
            marker = text.lower()
            for attribute in ("data-testid", "class", "aria-label"):
                value = chip.get_attribute(attribute)
                if isinstance(value, str):
                    marker = marker + " " + value.lower()
            if any(
                part in marker
                for part in (
                    "beli",
                    "keranjang",
                    "cart",
                    "checkout",
                    "share",
                    "bagikan",
                    "favorit",
                    "wishlist",
                    "follow",
                    "lihat",
                    "selengkapnya",
                )
            ):
                continue
            seen.append(text)
            chip.click(timeout=3000)
            page.wait_for_timeout(350)
            price_text = tokopedia_current_price_text(page)
            if price_text:
                prices.extend(normalize_prices(price_text))
        except PlaywrightError:
            continue
    return prices


def tokopedia_title(
    soup: BeautifulSoup,
    node: Dict[str, Any],
    cache_product: Dict[str, Any],
    url: str,
    canonical_title: str = "",
    vendor_name: str = "",
) -> str:
    """Return the title of the primary Tokopedia product."""
    title = tokopedia_heading_title(soup, url, canonical_title, vendor_name)
    if title:
        return title
    if canonical_title:
        return strip_tokopedia_title(canonical_title)
    if node:
        name = node.get("name")
        if isinstance(name, str) and tokopedia_title_matches(name, url, canonical_title):
            return strip_tokopedia_title(name)
    if cache_product:
        name = product_payload_name(cache_product)
        if name and tokopedia_title_matches(name, url, canonical_title):
            return name
    return ""


def image_from_value(value: Any) -> str:
    """Return the first product image URL of a cache value."""
    if isinstance(value, str):
        text = value.strip()
        if text.startswith("http") or text.startswith("//"):
            return clean_image_url(absolute_url(text))
        return ""
    if isinstance(value, list):
        for item in value:
            found = image_from_value(item)
            if found:
                return found
        return ""
    if isinstance(value, dict):
        for key in ("url", "imageUrl", "src", "image"):
            if key in value:
                found = image_from_value(value[key])
                if found:
                    return found
        return ""
    return ""


def is_generic_tokopedia_image(url: str) -> bool:
    """Return True when an image URL looks like a logo or a UI icon."""
    lowered = url.lower()
    for marker in ("logo", "icon", "badge", "sprite", "avatar", "placeholder"):
        if marker in lowered:
            return True
    return False


def tokopedia_image(
    soup: BeautifulSoup,
    node: Dict[str, Any],
    cache_product: Dict[str, Any],
    layout_image: str = "",
) -> str:
    """Return the image of the primary Tokopedia product."""
    image = clean_image_url(absolute_url(layout_image))
    if image == "":
        og_image = clean_image_url(absolute_url(soup_meta(soup, "og:image")))
        if og_image and not is_generic_tokopedia_image(og_image):
            image = og_image
    if image == "" and node:
        image = clean_image_url(json_ld_image(node.get("image")))
    if image == "":
        scope = tokopedia_pdp_container(soup)
        if scope is None:
            scope = soup
        element = select_tokopedia_element(scope, TOKOPEDIA_MAIN_IMAGE_SELECTOR)
        if element is None:
            element = select_tokopedia_element(scope, "[data-testid*='PDPMainImage' i] img")
        if element is None:
            element = select_tokopedia_element(scope, '#pdp_comp-product_media img[src*="tokopedia-static.net"]')
        if element is None and scope is not soup:
            element = select_tokopedia_element(soup, TOKOPEDIA_MAIN_IMAGE_SELECTOR)
        if element is not None:
            source = element.get("src", "") or element.get("data-src", "")
            if isinstance(source, str) and source:
                image = clean_image_url(absolute_url(source))
    if image == "" and cache_product:
        for key in ("imageUrl", "imageFront", "image", "images"):
            if key in cache_product:
                found = image_from_value(cache_product[key])
                if found:
                    image = found
                    break
    return image


def tokopedia_shop_name_element(soup: BeautifulSoup, url: str) -> Any:
    """Return the element that holds the primary Tokopedia shop name, or None."""
    for selector in TOKOPEDIA_SHOP_NAME_SELECTORS:
        element = select_tokopedia_element(soup, selector)
        if element is not None and soup_text(element):
            return element
    shop_slug = tokopedia_shop_slug(url)
    if shop_slug:
        target = "/" + shop_slug
        for link in soup.select("a[href]"):
            if is_ignored_tokopedia_element(link):
                continue
            href = link.get("href", "")
            if not isinstance(href, str):
                continue
            path = urlparse(href).path.rstrip("/")
            if path == target and soup_text(link):
                return link
    return None


def tokopedia_vendor_name(soup: BeautifulSoup, url: str, shop_element: Any = None) -> str:
    """Return the name of the primary Tokopedia shop."""
    if shop_element is None:
        shop_element = tokopedia_shop_name_element(soup, url)
    if shop_element is not None:
        name = shop_name_of(shop_element)
        if name == "":
            name = soup_text(shop_element)
        if name:
            return name
    shop_slug = tokopedia_shop_slug(url)
    if shop_slug:
        return format_shop_slug(shop_slug)
    return ""


def bare_rating(value: str) -> str:
    """Return a decimal rating from a short bare number, ignoring integers like 1."""
    text = clean_whitespace(value)
    if not text or len(text) > 10:
        return ""
    match = re.fullmatch(r"([0-5](?:[.,]\d{1,2})?)", text)
    if not match:
        return ""
    rating = normalize_rating(match.group(1))
    if "." not in rating:
        return ""
    return rating


def is_review_filter_element(element: Any) -> bool:
    """Return True when an element belongs to review filters instead of the shop badge."""
    sources: List[str] = []
    for attribute in ("class", "id", "data-testid", "aria-label", "title"):
        value = element.get(attribute)
        if isinstance(value, list):
            for item in value:
                sources.append(str(item))
        elif isinstance(value, str):
            sources.append(value)
    text = " ".join(sources).lower()
    for marker in ("review", "ulasan", "filter", "star-filter", "rating-filter"):
        if marker in text:
            return True
    return False


def tokopedia_store_rating(soup: BeautifulSoup, shop_element: Any) -> str:
    """Return the shop rating of the primary Tokopedia shop."""
    direct = select_tokopedia_element(soup, TOKOPEDIA_SHOP_RATING_SELECTOR)
    if direct is not None:
        value = element_rating(direct)
        if value:
            return value
        value = text_rating(soup_text(direct))
        if value:
            return value

    if shop_element is None:
        return ""

    value = element_rating(shop_element)
    if value:
        return value

    for sibling in (shop_element.find_next_sibling(), shop_element.find_previous_sibling()):
        if sibling is None or is_review_filter_element(sibling):
            continue
        value = element_rating(sibling)
        if value:
            return value
        value = text_rating(soup_text(sibling))
        if value:
            return value
        value = bare_rating(soup_text(sibling))
        if value:
            return value
        for element in sibling.select(
            "[data-testid*='rating' i], [class*='rating' i], [class*='star' i], "
            "[aria-label*='rating' i], [title*='rating' i]"
        ):
            if is_review_filter_element(element):
                continue
            value = element_rating(element)
            if value:
                return value
            value = bare_rating(soup_text(element))
            if value:
                return value

    current = shop_element.parent
    for _ in range(3):
        if current is None:
            break
        name = getattr(current, "name", "")
        if name in ("main", "body", "html"):
            break
        for element in current.select(
            "[data-testid*='rating' i], [class*='rating' i], [class*='star' i], "
            "[aria-label*='rating' i], [title*='rating' i]"
        ):
            if is_review_filter_element(element):
                continue
            value = element_rating(element)
            if value:
                return value
            value = bare_rating(soup_text(element))
            if value:
                return value
        current = current.parent
    return ""


def tokopedia_sold_count(soup: BeautifulSoup, layout_sold: str = "") -> str:
    """Return the sold count from the PDP selector, then from the page."""
    value = sold_count_from_text(layout_sold)
    if value:
        return value
    element = select_tokopedia_element(soup, "[data-testid='lblPDPDetailProductSoldCounter']")
    if element is not None:
        value = sold_count_from_text(soup_text(element))
        if value:
            return value
    return find_sold_count(soup)


def tokopedia_store_rating_from_credibility(soup: BeautifulSoup) -> str:
    """Return the first star rating inside the PDP shop credibility block."""
    credibility = select_tokopedia_element(soup, "#pdp_comp-shop_credibility")
    if credibility is None:
        return ""
    star = credibility.select_one('img[src*="action-star"]')
    target = None
    if star is not None:
        parent = star.parent
        if parent is not None:
            target = parent.parent
    if target is None:
        target = credibility.select_one("p")
    if target is None:
        target = credibility
    value = normalize_tokopedia_layout_rating(soup_text(target))
    if value:
        return value
    return ""


def tokopedia_description_text(soup: BeautifulSoup) -> str:
    """Return the PDP description with <br> and block tags as line breaks."""
    element = select_tokopedia_element(soup, "[data-testid='lblPDPDescriptionProduk']")
    return element_multiline_text(element)


def fill_tokopedia_from_soup(
    fields: Dict[str, str],
    soup: BeautifulSoup,
    node: Dict[str, Any],
    url: str,
    cache_product: Dict[str, Any],
    canonical_title: str = "",
    page: Optional[Page] = None,
) -> None:
    """Fill the fields of a Tokopedia product from the primary PDP only."""
    shop_element = tokopedia_shop_name_element(soup, url)
    vendor = tokopedia_vendor_name(soup, url, shop_element)

    layout: Dict[str, str] = {}
    if page is not None:
        layout = tokopedia_layout_data(page, vendor)
    layout_vendor = clean_whitespace(layout.get("vendor_name", ""))
    if layout_vendor:
        vendor = layout_vendor
    fields["vendor"] = vendor

    heading_element = find_tokopedia_heading_element(soup, url, canonical_title, vendor)

    layout_title = ""
    candidate = strip_tokopedia_title(layout.get("title", ""))
    if candidate and vendor:
        lowered = candidate.lower()
        vendor_lowered = vendor.lower()
        if lowered == vendor_lowered or lowered in vendor_lowered:
            candidate = ""
    if candidate:
        title_source = layout.get("title_source", "")
        if title_source == "pdp":
            layout_title = candidate
        elif tokopedia_title_matches(candidate, url, canonical_title):
            layout_title = candidate
        elif tokopedia_title_matches(candidate, url, canonical_title, slug_threshold=0.25):
            layout_title = candidate
    fields["title"] = layout_title
    if fields["title"] == "":
        fields["title"] = tokopedia_title(soup, node, cache_product, url, canonical_title, vendor)

    fields["image"] = tokopedia_image(soup, node, cache_product, layout.get("image", ""))

    price_element = find_tokopedia_price_element(soup, heading_element)
    fields["product_rating"] = normalize_tokopedia_layout_rating(layout.get("product_rating", ""))
    if fields["product_rating"] == "":
        fields["product_rating"] = tokopedia_product_rating_between(soup, heading_element, price_element)
    if fields["product_rating"] == "":
        order_index: Dict[int, int] = {}
        for position, element in enumerate(soup.find_all(True)):
            order_index[id(element)] = position
        candidates = find_rating_candidates(soup)
        product_rating, _store_rating = assign_ratings(candidates, shop_element, order_index)
        fields["product_rating"] = product_rating

    fields["store_rating"] = normalize_tokopedia_layout_rating(layout.get("store_rating", ""))
    if fields["store_rating"] == "":
        fields["store_rating"] = tokopedia_store_rating_from_credibility(soup)
    if fields["store_rating"] == "":
        fields["store_rating"] = tokopedia_store_rating(soup, shop_element)

    fields["sold_count"] = tokopedia_sold_count(soup, layout.get("sold_text", ""))

    fields["description"] = clean_multiline(layout.get("description", ""))
    if fields["description"] == "":
        fields["description"] = tokopedia_description_text(soup)

    if fields["title"]:
        prices = tokopedia_prices(
            soup,
            node,
            cache_product,
            page,
            layout.get("price_text", ""),
            heading_element,
            price_element,
        )
        set_price_range(fields, prices)




def fill_tokopedia_from_cache(fields: Dict[str, str], payload: Any, url: str, cache_product: Dict[str, Any], canonical_title: str = "") -> None:
    """Copy the title, price range and image of the Tokopedia hydration cache."""
    if not payload:
        return
    if not cache_product:
        cache_product = find_tokopedia_cache_product(payload, url, canonical_title)
    if not cache_product:
        return
    if fields["title"] == "":
        name = product_payload_name(cache_product)
        if name and tokopedia_title_matches(name, url, canonical_title):
            fields["title"] = name
    if fields["price_min"] == "":
        set_price_range(fields, tokopedia_cache_prices(cache_product))
    if fields["image"] == "":
        for key in ("imageUrl", "imageFront", "image", "images"):
            if key in cache_product:
                image = image_from_value(cache_product[key])
                if image:
                    fields["image"] = image
                    break


def extract_fields(soup: BeautifulSoup, page: Page, url: str) -> Dict[str, str]:
    """Extract the PDP fields of a Tokopedia product page."""
    fields = empty_fields()
    canonical_title = tokopedia_canonical_title(soup, page, url)

    payloads: List[Any] = []
    window_payload = extract_page_cache(page)
    if window_payload:
        payloads.append(window_payload)
    payloads.extend(tokopedia_script_payloads(soup))

    cache_product: Dict[str, Any] = {}
    for payload in payloads:
        cache_product = find_tokopedia_cache_product(payload, url, canonical_title)
        if cache_product:
            break

    node = soup_json_ld(soup, url, True, canonical_title)
    fill_tokopedia_from_soup(fields, soup, node, url, cache_product, canonical_title, page)

    payload = None
    if payloads:
        payload = payloads[0]
    fill_tokopedia_from_cache(fields, payload, url, cache_product, canonical_title)

    if fields["title"] == "":
        fields["price_min"] = ""
        fields["price_max"] = ""
        fields["image"] = ""
        fields["product_rating"] = ""
        fields["sold_count"] = ""
    return fields
