"""Shared helpers for the GudangPC marketplace scrapers.

This module holds the generic pieces used by every marketplace worker:
dataclasses, URL helpers, price/rating/sold parsers, JSON-LD helpers, page
state detection, Playwright profile management and the CSV/XLSX writers.
"""

from __future__ import annotations

import csv
import json
import re
import unicodedata
from dataclasses import dataclass
from datetime import date
from pathlib import Path
from typing import Any, Dict, List, Optional, Tuple
from urllib.parse import unquote, urlparse

import pandas as pd
from bs4 import BeautifulSoup
from playwright.sync_api import Error as PlaywrightError
from playwright.sync_api import Page, TimeoutError as PlaywrightTimeoutError
from playwright.sync_api import sync_playwright

SCRIPT_DIR = Path(__file__).resolve().parent
PROFILE_ROOT = SCRIPT_DIR / ".profiles"

OUTPUT_COLUMNS: List[str] = [
    "product_slug",
    "name",
    "category_slug",
    "brand_slug",
    "marketplace",
    "vendor_slug",
    "vendor_name",
    "price_idr",
    "price_max_idr",
    "affiliate_url",
    "source_url",
    "external_id",
    "seller_title",
    "product_rating",
    "sold_count",
    "store_rating",
    "short_description",
    "description",
    "image_url",
    "notes",
]

MARKETPLACE_BY_DOMAIN: Dict[str, str] = {
    "shopee.co.id": "shopee",
    "tokopedia.com": "tokopedia",
    "lazada.co.id": "lazada",
    "blibli.com": "blibli",
    "tiktok.com": "tiktok",
}

SHORT_LINK_DOMAINS: Dict[str, str] = {
    "shope.ee": "shopee",
    "s.shopee.co.id": "shopee",
    "tokopedia.link": "tokopedia",
    "vt.tiktok.com": "tiktok",
}

SUPPORTED_MARKETPLACES: Tuple[str, ...] = (
    "blibli",
    "lazada",
    "shopee",
    "tiktok",
    "tokopedia",
)

LOGIN_URLS: Dict[str, str] = {
    "blibli": "https://www.blibli.com",
    "shopee": "https://shopee.co.id",
    "tokopedia": "https://www.tokopedia.com",
    "tiktok": "https://www.tiktok.com",
}

PROFILE_FOLDERS: Dict[str, str] = {
    "blibli": "blibli",
    "shopee": "shopee",
    "tokopedia": "tokopedia_browser",
    "tiktok": "tiktok",
}

TARGET_METADATA_COLUMNS: Tuple[str, ...] = (
    "product_slug",
    "name",
    "category_slug",
    "brand_slug",
    "vendor_slug",
    "marketplace",
)

CHROMIUM_ARGS: List[str] = ["--disable-http2", "--disable-quic"]

GOTO_TIMEOUT_MS = 45_000
READY_TIMEOUT_MS = 45_000
SETTLE_TIMEOUT_MS = 5_000
SLEEP_MIN_SECONDS = 3.0
SLEEP_MAX_SECONDS = 6.0
PRICE_TEXT_LIMIT = 120
SHOP_TEXT_LIMIT = 80
RATING_TEXT_LIMIT = 60
RATING_KEYWORDS: Tuple[str, ...] = ("rating", "bintang", "star")
SHOP_TEXT_BLOCKLIST: Tuple[str, ...] = (
    "icon",
    "cart",
    "search",
    "menu",
    "log in",
    "login",
    "register",
    "home",
    "download",
    "language",
    "bahasa",
    "english",
    "setting",
    "notification",
    "chat",
    "help",
    "courier",
    "favorite",
    "shopping",
    "kunjungi toko",
    "lihat toko",
    "visit shop",
    "chat sekarang",
    "ikuti",
    "follow",
    "shopee",
)
SOLD_PATTERN_AFTER = re.compile(
    r"(?:terjual|sold)\s*:?\s*(\d+(?:[.,]\d+)?)\s*(rb|ribu|k|jt|juta|m)?\+?",
    re.IGNORECASE,
)
SOLD_PATTERN_BEFORE = re.compile(
    r"(?<![\d.,])(\d+(?:[.,]\d+)?)\s*(rb|ribu|k|jt|juta|m)?\+?\s*(?:terjual|sold)\b",
    re.IGNORECASE,
)
RATING_NUMBER_PATTERN = re.compile(r"(?<![\d.,])([0-5](?:[.,]\d{1,2})?)(?![\d.,])")
SHOP_LINK_PATTERN = re.compile(r"/shop/[a-z0-9\-_]+", re.IGNORECASE)
SHOP_PROMO_PATTERN = re.compile(r"pengembalian|bebas|dulu|\bcod\b", re.IGNORECASE)
SHOP_NAME_WORDS = 5
BAD_IMAGE_PARTS: Tuple[str, ...] = ("t.co", "twitter")
PRICE_NOISE_PATTERN = re.compile(
    r"(?:harga sebelum diskon|sebelum diskon|original price|diskon|voucher|potongan|"
    r"hemat|cashback|cicilan|angsuran|ongkir|gratis ongkir|kirim|estimasi)",
    re.IGNORECASE,
)
TOKOPEDIA_SLUG_STOPWORDS: Tuple[str, ...] = (
    "tokopedia",
    "product",
    "produk",
    "original",
    "ori",
    "new",
    "promo",
    "murah",
    "garansi",
    "resmi",
    "official",
    "ready",
    "stock",
    "stok",
    "free",
    "gratis",
    "cod",
    "shop",
    "store",
    "toko",
    "the",
    "and",
    "for",
    "with",
    "dari",
    "dan",
    "yang",
    "di",
    "ke",
    "of",
    "in",
    "on",
)

CAPTCHA_MARKERS: Tuple[str, ...] = (
    "security check",
    "drag the puzzle piece",
    "verify to continue",
    "/verify/captcha",
    "/verify/traffic",
    "captcha",
)

LOGIN_MARKERS: Tuple[str, ...] = ("masuk diperlukan", "/buyer/login")

REGION_MARKERS: Tuple[str, ...] = (
    "not currently available in your country or region",
    "tidak tersedia di negara atau wilayah anda",
)

UNAVAILABLE_MARKERS: Tuple[str, ...] = (
    "stok habis",
    "stok tidak tersedia",
    "stok kosong",
    "produk tidak ditemukan",
    "produk tidak tersedia",
    "produk telah dihapus",
    "toko tutup",
    "toko sedang libur",
    "toko sudah tutup",
    "barang tidak tersedia",
    "out of stock",
    "sold out",
    "currently unavailable",
    "this product is no longer available",
    "product not found",
    "page not found",
)

OUT_OF_STOCK_NOTE = "out_of_stock"

XLSX_COLUMN_WIDTHS: Dict[str, int] = {
    "product_slug": 26,
    "name": 34,
    "category_slug": 16,
    "brand_slug": 14,
    "marketplace": 14,
    "vendor_slug": 22,
    "vendor_name": 24,
    "price_idr": 14,
    "price_max_idr": 14,
    "affiliate_url": 46,
    "source_url": 46,
    "external_id": 26,
    "seller_title": 46,
    "product_rating": 14,
    "sold_count": 12,
    "store_rating": 13,
    "short_description": 40,
    "description": 40,
    "image_url": 46,
    "notes": 20,
}


@dataclass
class ScrapeResult:
    """One scraped target, ready to be written to the output file."""

    marketplace: str = ""
    vendor_name: str = ""
    price_min_idr: str = ""
    price_max_idr: str = ""
    affiliate_url: str = ""
    source_url: str = ""
    external_id: str = ""
    seller_title: str = ""
    product_rating: str = ""
    sold_count: str = ""
    store_rating: str = ""
    short_description: str = ""
    description: str = ""
    image_url: str = ""
    notes: str = ""


def url_host(url: str) -> str:
    """Return the lower case host of a URL without a leading www."""
    parsed = urlparse(url.strip())
    host = (parsed.hostname or "").lower()
    if host.startswith("www."):
        host = host[4:]
    return host


def detect_marketplace(url: str) -> str:
    """Return the marketplace slug of a URL, or an empty string when unknown."""
    host = url_host(url)
    if host in SHORT_LINK_DOMAINS:
        return SHORT_LINK_DOMAINS[host]
    if host == "shop-id.tokopedia.com" or host.endswith(".shop-id.tokopedia.com"):
        return "tiktok"
    for domain, slug in MARKETPLACE_BY_DOMAIN.items():
        if host == domain or host.endswith("." + domain):
            return slug
    return ""


def url_path_segments(url: str) -> List[str]:
    """Return the non-empty segments of the URL path."""
    parsed = urlparse(url.strip())
    return [segment for segment in parsed.path.split("/") if segment]


def tokopedia_page_keys(url: str) -> List[str]:
    """Return the product slug and every long numeric id of a Tokopedia URL."""
    keys: List[str] = []
    segments = url_path_segments(url)
    if not segments:
        return keys
    slug = segments[-1].lower()
    if slug:
        keys.append(slug)
    for match in re.finditer(r"\d{5,}", slug):
        value = match.group(0)
        if value not in keys:
            keys.append(value)
    return keys


def tokopedia_slug_tokens(url: str) -> List[str]:
    """Return the meaningful product keywords of the Tokopedia URL slug."""
    segments = url_path_segments(url)
    if not segments:
        return []
    slug = re.sub(r"\d{5,}", " ", segments[-1].lower())
    tokens: List[str] = []
    for token in re.split(r"[^a-z0-9]+", slug):
        if not token:
            continue
        if token.isdigit():
            if token == "0" or len(token) > 4:
                continue
        elif len(token) < 2:
            continue
        if token in TOKOPEDIA_SLUG_STOPWORDS:
            continue
        if token not in tokens:
            tokens.append(token)
    return tokens


def text_tokens(text: str) -> List[str]:
    """Return the lower case word tokens of a text."""
    return re.findall(r"[a-z0-9]+", text.lower())


def tokopedia_title_matches(
    title: str,
    url: str,
    canonical_title: str = "",
    slug_threshold: float = 0.5,
) -> bool:
    """Return True when a title belongs to the Tokopedia product of the URL."""
    title_value = strip_tokopedia_title(title)
    if not title_value:
        return False
    title_tokens = set(text_tokens(title_value))
    if not title_tokens:
        return False

    references: List[Tuple[str, float]] = []
    if canonical_title:
        references.append((strip_tokopedia_title(canonical_title), 0.7))
    slug_tokens = tokopedia_slug_tokens(url)
    if slug_tokens:
        references.append((" ".join(slug_tokens), slug_threshold))

    for reference, threshold in references:
        reference_tokens = text_tokens(reference)
        if not reference_tokens:
            continue
        unique_tokens: List[str] = []
        for token in reference_tokens:
            if token not in unique_tokens:
                unique_tokens.append(token)
        matched = 0
        for token in unique_tokens:
            if token in title_tokens:
                matched += 1
        if len(unique_tokens) >= 2:
            if matched < 2:
                continue
        elif matched < 1:
            continue
        score = matched / len(unique_tokens)
        if score < threshold:
            continue
        numeric_tokens: List[str] = []
        for token in unique_tokens:
            if token.isdigit() and token != "0":
                numeric_tokens.append(token)
        if numeric_tokens:
            title_numbers = set()
            for token in title_tokens:
                if token.isdigit():
                    title_numbers.add(token)
            missing_number = False
            for token in numeric_tokens:
                if token not in title_numbers:
                    missing_number = True
                    break
            if missing_number:
                continue
        return True
    return False


def strip_tokopedia_title(title: str) -> str:
    """Remove the Tokopedia shop suffix from a product title."""
    value = clean_whitespace(title)
    suffix = " | tokopedia"
    if value.lower().endswith(suffix):
        value = value[:-len(suffix)].strip()
        parts = value.rsplit(" - ", 2)
        if len(parts) >= 2:
            value = parts[0].strip()
    return value


def external_id_from_url(marketplace: str, url: str) -> str:
    """Return a stable listing id taken from the product URL, or an empty string."""
    parsed = urlparse(url.strip())
    path = unquote(parsed.path)
    if marketplace == "shopee":
        match = re.search(r"-i\.(\d+)\.(\d+)", path)
        if match:
            return match.group(1) + "." + match.group(2)
        match = re.search(r"/product/(\d+)/(\d+)", path)
        if match:
            return match.group(1) + "." + match.group(2)
    elif marketplace == "lazada":
        match = re.search(r"-i(\d+)(?:-s(\d+))?\.html", path)
        if match:
            if match.group(2):
                return match.group(1) + "-" + match.group(2)
            return match.group(1)
    elif marketplace == "blibli":
        match = re.search(r"(?:ps|pc|is)--([A-Za-z0-9\-]+)", path)
        if match:
            return match.group(1)[:100]
    elif marketplace == "tiktok":
        match = re.search(r"/(?:product|item)/(\d{6,})", path)
        if match:
            return match.group(1)
        match = re.search(r"(?:product_id|item_id)=(\d{6,})", parsed.query)
        if match:
            return match.group(1)[:100]
    numbers = re.findall(r"\d{6,}", path)
    if marketplace == "tokopedia" and numbers:
        return "-".join(numbers)[:100]
    if numbers:
        return numbers[-1]
    return ""


def profile_dir(site: str) -> Path:
    """Return the folder that holds the saved browser profile of a marketplace."""
    return PROFILE_ROOT / site


def short_reason(error: Exception) -> str:
    """Return a short single word reason for an exception."""
    text = str(error).strip()
    if not text:
        text = error.__class__.__name__
    text = re.sub(r"\s+", " ", text)
    text = re.sub(r"[^a-zA-Z0-9_:\-]+", "_", text)
    return text.strip("_").lower()[:80]


def apply_stealth(page: Page) -> None:
    """Apply playwright-stealth to a page, supporting the 2.x and the 1.x API."""
    try:
        from playwright_stealth import Stealth
    except ImportError:
        Stealth = None  # type: ignore[assignment]

    if Stealth is not None:
        try:
            Stealth().use_sync(page)
            return
        except Exception:
            pass

    try:
        from playwright_stealth import stealth_sync

        stealth_sync(page)
    except Exception:
        pass


def digits_from_number(number: str) -> str:
    """Return the integer digits of one price token, e.g. '194.000' -> '194000'."""
    if re.fullmatch(r"\d+[.,]\d{1,2}", number):
        integer_part = re.split(r"[.,]", number, maxsplit=1)[0]
        return re.sub(r"\D", "", integer_part)
    number = re.sub(r"[,.](\d{2})$", "", number)
    return re.sub(r"\D", "", number)


def normalize_price(text: str) -> str:
    """Return the digits of the first price in a text, e.g. 'Rp 194.000' -> '194000'."""
    if not text:
        return ""
    cleaned = text.replace("Rp", " ").replace("IDR", " ")
    match = re.search(r"\d[\d.,]*", cleaned)
    if not match:
        return ""
    return digits_from_number(match.group(0))


def normalize_prices(text: str) -> List[str]:
    """Return every price in a text as digits, e.g. 'Rp 10.000 - Rp 20.000'."""
    if not text:
        return []
    prices: List[str] = []
    has_currency = re.search(r"(?:Rp|IDR)", text, re.IGNORECASE) is not None
    if has_currency:
        patterns = (
            r"(?:Rp|IDR)\s*(\d[\d.,]*)",
            r"(?:-|–|—|\bto\b|\bs/d\b)\s*(?:Rp|IDR)?\s*(\d[\d.,]*)",
        )
        for pattern in patterns:
            for match in re.finditer(pattern, text, re.IGNORECASE):
                digits = digits_from_number(match.group(1))
                if digits:
                    prices.append(digits)
        return prices
    for match in re.finditer(r"\d[\d.,]*", text):
        digits = digits_from_number(match.group(0))
        if digits:
            prices.append(digits)
    return prices


def price_from_value(value: Any) -> str:
    """Return a positive price as digit text from a JSON or cache value."""
    if isinstance(value, bool):
        return ""
    if isinstance(value, int):
        if value <= 0:
            return ""
        return str(value)
    if isinstance(value, float):
        if value <= 0:
            return ""
        return str(int(value))
    if isinstance(value, str):
        return normalize_price(value)
    return ""


def set_price_range(fields: Dict[str, str], prices: List[str]) -> None:
    """Store the lowest and the highest positive price of a list into the fields."""
    values: List[int] = []
    for price in prices:
        if not price:
            continue
        try:
            value = int(price)
        except ValueError:
            continue
        if value > 0:
            values.append(value)
    if not values:
        return
    minimum = min(values)
    maximum = max(values)
    fields["price_min"] = str(minimum)
    fields["price_max"] = ""
    if maximum > minimum:
        fields["price_max"] = str(maximum)


def find_values_deep(payload: Any, keys: Tuple[str, ...]) -> List[Any]:
    """Return every value found for any of the given keys in a nested payload."""
    values: List[Any] = []
    if isinstance(payload, dict):
        for key in keys:
            if key in payload:
                value = payload[key]
                if value is not None and value != "":
                    values.append(value)
        for value in payload.values():
            values.extend(find_values_deep(value, keys))
    elif isinstance(payload, list):
        for item in payload:
            values.extend(find_values_deep(item, keys))
    return values


def find_key_deep(payload: Any, keys: Tuple[str, ...]) -> Any:
    """Return the first value found for any of the given keys in a nested payload."""
    if isinstance(payload, dict):
        for key in keys:
            if key in payload:
                value = payload[key]
                if value is not None and value != "":
                    return value
        for value in payload.values():
            found = find_key_deep(value, keys)
            if found is not None:
                return found
    elif isinstance(payload, list):
        for item in payload:
            found = find_key_deep(item, keys)
            if found is not None:
                return found
    return None


def iter_json_ld_nodes(payload: Any) -> List[Dict[str, Any]]:
    """Return every JSON-LD object of a parsed script payload."""
    nodes: List[Dict[str, Any]] = []
    if isinstance(payload, dict):
        nodes.append(payload)
        graph = payload.get("@graph")
        if isinstance(graph, list):
            for item in graph:
                if isinstance(item, dict):
                    nodes.append(item)
    elif isinstance(payload, list):
        for item in payload:
            nodes.extend(iter_json_ld_nodes(item))
    return nodes


def is_product_node(node: Dict[str, Any]) -> bool:
    """Return True when a JSON-LD object describes a product."""
    node_type = node.get("@type")
    if isinstance(node_type, list):
        values = [str(value).lower() for value in node_type]
    else:
        values = [str(node_type).lower()]
    for value in values:
        if value == "product" or value.endswith("/product"):
            return True
    return False


def json_ld_offer_prices(offer: Dict[str, Any]) -> List[str]:
    """Return the in-stock prices of one JSON-LD offer."""
    availability = str(offer.get("availability", "")).lower()
    if "outofstock" in availability:
        return []
    prices: List[str] = []
    for key in ("price", "lowPrice", "highPrice"):
        if key in offer:
            value = price_from_value(offer[key])
            if value:
                prices.append(value)
    specification = offer.get("priceSpecification")
    if isinstance(specification, dict):
        for key in ("price", "lowPrice", "highPrice"):
            if key in specification:
                value = price_from_value(specification[key])
                if value:
                    prices.append(value)
    elif isinstance(specification, list):
        for item in specification:
            if not isinstance(item, dict):
                continue
            for key in ("price", "lowPrice", "highPrice"):
                if key in item:
                    value = price_from_value(item[key])
                    if value:
                        prices.append(value)
    return prices


def json_ld_prices(node: Dict[str, Any]) -> List[str]:
    """Return every in-stock price of a JSON-LD product node."""
    offers = node.get("offers")
    prices: List[str] = []
    if isinstance(offers, list):
        for offer in offers:
            if isinstance(offer, dict):
                prices.extend(json_ld_offer_prices(offer))
    elif isinstance(offers, dict):
        prices.extend(json_ld_offer_prices(offers))
    return prices


def json_ld_seller_name(node: Dict[str, Any]) -> str:
    """Return seller name from JSON-LD offers if present."""
    offers = node.get("offers")
    offer_list: List[Dict[str, Any]] = []
    if isinstance(offers, dict):
        offer_list.append(offers)
    elif isinstance(offers, list):
        offer_list.extend(item for item in offers if isinstance(item, dict))
    for offer in offer_list:
        seller = offer.get("seller")
        if isinstance(seller, dict):
            name = seller.get("name")
            if isinstance(name, str) and name.strip():
                return clean_whitespace(name)
    return ""


def json_ld_rating(node: Dict[str, Any]) -> str:
    """Return aggregateRating.ratingValue from JSON-LD if present."""
    agg = node.get("aggregateRating")
    if isinstance(agg, dict):
        val = agg.get("ratingValue")
        if val is not None:
            return normalize_rating(str(val))
    return ""


def json_ld_image(value: Any) -> str:
    """Return the first image URL of a JSON-LD image value."""
    if isinstance(value, str):
        return absolute_url(value)
    if isinstance(value, list):
        for item in value:
            found = json_ld_image(item)
            if found:
                return found
        return ""
    if isinstance(value, dict):
        url = value.get("url")
        if isinstance(url, str):
            return absolute_url(url)
    return ""


def absolute_url(url: str) -> str:
    """Return an absolute URL, adding https:// to a protocol relative URL."""
    value = url.strip()
    if value.startswith("//"):
        return "https:" + value
    return value


EMOJI_PATTERN = re.compile(
    "["
    "\U0001F300-\U0001FAFF"
    "\U0001F1E6-\U0001F1FF"
    "\u2600-\u26FF"
    "\u2700-\u27BF"
    "\uFE0F"
    "\u200D"
    "]"
)
PROMO_BRACKET_PATTERN = re.compile(
    r"\[[^\]]*\]|\([^)]*\)|\{[^}]*\}|【[^】]*】|（[^）]*）|「[^」]*」|『[^』]*』"
)


def clean_whitespace(text: str) -> str:
    """Collapse every run of whitespace into a single space and strip the result."""
    return re.sub(r"\s+", " ", text).strip()


def clean_product_name(text: str) -> str:
    """Return a scraped product title without promo bracket blocks or emojis."""
    value = EMOJI_PATTERN.sub(" ", text)
    value = PROMO_BRACKET_PATTERN.sub(" ", value)
    value = clean_whitespace(value)
    value = value.strip(" -|_•*~")
    return clean_whitespace(value)


def slugify(text: str) -> str:
    """Return a lowercase alphanumeric-and-dash slug."""
    normalized = unicodedata.normalize("NFKD", text)
    ascii_text = normalized.encode("ascii", "ignore").decode("ascii")
    slug = re.sub(r"[^a-z0-9]+", "-", ascii_text.lower())
    return slug.strip("-")


def clean_multiline(text: str) -> str:
    """Return a trimmed text that keeps single line breaks and one blank line."""
    value = text.replace("\r", "")
    lines: List[str] = []
    blank = False
    for raw in value.split("\n"):
        line = clean_whitespace(raw)
        if line:
            lines.append(line)
            blank = False
        elif lines and not blank:
            lines.append("")
            blank = True
    while lines and lines[-1] == "":
        lines.pop()
    return "\n".join(lines)


def soup_text(node: Any) -> str:
    """Return the clean text of a BeautifulSoup node."""
    if node is None:
        return ""
    return clean_whitespace(node.get_text(separator=" ", strip=True))


def soup_meta(soup: BeautifulSoup, name: str) -> str:
    """Return the content of a meta tag of the parsed page."""
    for attribute in ("property", "name"):
        tag = soup.find("meta", attrs={attribute: name})
        if tag is None:
            continue
        content = tag.get("content", "")
        if isinstance(content, str) and content.strip():
            return clean_whitespace(content)
    return ""


def product_node_matches_page(node: Dict[str, Any], keys: List[str]) -> bool:
    """Return True when a JSON-LD product node points at the current page."""
    values: List[str] = []
    for key in ("url", "@id", "sku", "productID", "productId", "product_id"):
        value = node.get(key)
        if isinstance(value, (str, int, float)):
            values.append(str(value).lower())
        elif isinstance(value, dict):
            for subkey in ("value", "@id", "url", "sku"):
                subvalue = value.get(subkey)
                if isinstance(subvalue, (str, int, float)):
                    values.append(str(subvalue).lower())
        elif isinstance(value, list):
            for item in value:
                if isinstance(item, (str, int, float)):
                    values.append(str(item).lower())
    for key in keys:
        for value in values:
            if key in value:
                return True
    return False


def soup_json_ld(
    soup: BeautifulSoup,
    url: str = "",
    require_match: bool = False,
    canonical_title: str = "",
) -> Dict[str, Any]:
    """Return the JSON-LD product object that matches the current page."""
    products: List[Dict[str, Any]] = []
    for script in soup.find_all("script", attrs={"type": "application/ld+json"}):
        try:
            payload = json.loads(script.string or script.get_text())
        except (ValueError, TypeError):
            continue
        for node in iter_json_ld_nodes(payload):
            if is_product_node(node):
                products.append(node)

    keys = tokopedia_page_keys(url)
    for node in products:
        if keys and product_node_matches_page(node, keys):
            return node
        if require_match:
            name = node.get("name")
            if isinstance(name, str) and tokopedia_title_matches(name, url, canonical_title):
                return node
    if require_match:
        return {}
    if products:
        return products[0]
    return {}


def extract_page_cache(page: Page) -> Any:
    """Return the window cache payload of the page, or None."""
    for expression in ("() => window.__NEXT_DATA__ || null", "() => window.__cache || null"):
        try:
            payload = page.evaluate(expression)
        except PlaywrightError:
            payload = None
        if payload:
            return payload
    return None


def normalize_rating(value: str) -> str:
    """Return a rating as a number string, e.g. '4,9' -> '4.9'."""
    text = value.strip().replace(",", ".")
    try:
        number = float(text)
    except ValueError:
        return ""
    if number <= 0 or number > 5:
        return ""
    return str(round(number, 2))


def element_keywords(element: Any) -> List[str]:
    """Return the texts of an element that can say that it carries a rating."""
    classes = element.get("class") or []
    if isinstance(classes, str):
        classes = [classes]
    sources = [" ".join(classes)]
    sources.append(element.get_text(separator=" ", strip=True))
    for attribute in ("title", "aria-label", "content", "data-rating", "data-testid", "data-qa-locator", "id"):
        value = element.get(attribute)
        if isinstance(value, str) and value:
            sources.append(value)
    return sources


def element_numbers(element: Any) -> List[str]:
    """Return the visible texts of an element that can hold the rating number."""
    sources = [element.get_text(separator=" ", strip=True)]
    for attribute in ("title", "aria-label", "content", "data-rating"):
        value = element.get(attribute)
        if isinstance(value, str) and value:
            sources.append(value)
    return sources


def element_rating(element: Any) -> str:
    """Return the rating of an element as a number, e.g. '4.9', or an empty string."""
    has_keyword = False
    for source in element_keywords(element):
        lowered = source.lower()
        for keyword in RATING_KEYWORDS:
            if keyword in lowered:
                has_keyword = True
    if not has_keyword:
        return ""

    for source in element_numbers(element):
        if not source or len(source) > RATING_TEXT_LIMIT:
            continue
        match = RATING_NUMBER_PATTERN.search(source)
        if match:
            return normalize_rating(match.group(1))
    return ""


def text_rating(text: str) -> str:
    """Return the rating of a short text that mentions a rating, e.g. 'Rating 4.9'."""
    value = text.strip()
    if not value or len(value) > RATING_TEXT_LIMIT:
        return ""
    lowered = value.lower()
    has_keyword = False
    for keyword in RATING_KEYWORDS:
        if keyword in lowered:
            has_keyword = True
    if not has_keyword:
        return ""
    match = RATING_NUMBER_PATTERN.search(value)
    if not match:
        return ""
    return normalize_rating(match.group(1))


def find_rating_candidates(soup: BeautifulSoup) -> List[Tuple[Any, str]]:
    """Return every element that carries a rating, in document order."""
    candidates: List[Tuple[Any, str]] = []
    seen: set = set()

    for element in soup.select(
        "[class*='rating' i], [class*='star' i], [class*='bintang' i], "
        "[id*='rating' i], [data-testid*='rating' i], [data-qa-locator*='rating' i]"
    ):
        value = element_rating(element)
        if not value:
            continue
        key = id(element)
        if key in seen:
            continue
        seen.add(key)
        candidates.append((element, value))

    for text_node in soup.find_all(string=True):
        value = text_rating(str(text_node))
        if not value:
            continue
        parent = text_node.parent
        if parent is None:
            continue
        key = id(parent)
        if key in seen:
            continue
        seen.add(key)
        candidates.append((parent, value))

    return candidates


def is_in_footer(element: Any) -> bool:
    """Return True when the element sits inside a footer or a navigation block."""
    for parent in element.parents:
        name = getattr(parent, "name", "")
        if name in ("footer", "nav"):
            return True
    return False


def is_shop_name_text(text: str) -> bool:
    """Return True when a text can be the name of a shop."""
    if not text:
        return False
    lowered = text.lower()
    for blocked in SHOP_TEXT_BLOCKLIST:
        if blocked in lowered:
            return False
    if SHOP_PROMO_PATTERN.search(lowered):
        return False
    return True


def shop_name_of(element: Any) -> str:
    """Return the shop name of a shop element, without the rating or the address."""
    if element is None:
        return ""
    for child in element.find_all(True):
        classes = child.get("class") or []
        if isinstance(classes, str):
            classes = [classes]
        class_text = " ".join(classes).lower()
        if "title" not in class_text and "name" not in class_text:
            continue
        text = soup_text(child)
        if not text or len(text) > SHOP_TEXT_LIMIT:
            continue
        if text_rating(text) != "":
            continue
        if not is_shop_name_text(text):
            continue
        return text

    text = soup_text(element)
    if not text or len(text) > SHOP_TEXT_LIMIT:
        return ""
    if text_rating(text) != "":
        return ""
    if not is_shop_name_text(text):
        return ""
    return text


def find_shop_element(soup: BeautifulSoup, selectors: Dict[str, Any]) -> Any:
    """Return the element that holds the shop name, or None."""
    link_selector = ""
    if "shop_link" in selectors:
        link_selector = str(selectors["shop_link"])

    if link_selector:
        element = find_shop_link(soup, link_selector)
        if element is not None:
            return element

    for selector in selectors["vendor"]:
        for element in soup.select(selector):
            if not shop_name_of(element):
                continue
            if is_in_footer(element):
                continue
            return element

    element = find_shop_link(soup, "a[href*='/shop']")
    if element is not None:
        return element

    return None


def find_shop_link(soup: BeautifulSoup, selector: str) -> Any:
    """Return the link that points to the shop page, or None."""
    for element in soup.select(selector):
        href = element.get("href", "")
        if not isinstance(href, str):
            continue
        if not SHOP_LINK_PATTERN.search(href):
            continue
        text = soup_text(element)
        if not text or len(text) > SHOP_TEXT_LIMIT:
            continue
        if len(text.split()) > SHOP_NAME_WORDS:
            continue
        if not is_shop_name_text(text):
            continue
        if is_in_footer(element):
            continue
        return element
    return None


def assign_ratings(candidates: List[Tuple[Any, str]], shop_element: Any, order_index: Dict[int, int]) -> Tuple[str, str]:
    """Return the product rating and the store rating of a page."""
    product_rating = ""
    store_rating = ""
    shop_position = -1
    if shop_element is not None:
        shop_position = order_index.get(id(shop_element), -1)

    for element, value in candidates:
        inside_shop = False
        if shop_element is not None:
            inside_shop = element is shop_element or shop_element in element.parents
        if inside_shop:
            if store_rating == "":
                store_rating = value
            continue
        position = order_index.get(id(element), -1)
        if shop_position >= 0 and position < shop_position:
            if product_rating == "":
                product_rating = value
            continue
        if store_rating == "":
            store_rating = value

    if shop_position < 0 and candidates:
        product_rating = candidates[0][1]
        if len(candidates) > 1:
            store_rating = candidates[1][1]

    return product_rating, store_rating


def parse_sold_number(num_str: str, suffix: Optional[str]) -> str:
    """Convert sold count tokens like ('1,2', 'RB') -> '1200' or ('8', None) -> '8'."""
    if not num_str:
        return ""
    unit = (suffix or "").lower()
    if unit in ("rb", "ribu", "k"):
        multiplier = 1_000
    elif unit in ("jt", "juta", "m"):
        multiplier = 1_000_000
    else:
        multiplier = 1

    if multiplier > 1:
        normalized = num_str.replace(",", ".")
        try:
            return str(int(round(float(normalized) * multiplier)))
        except ValueError:
            return ""

    digits = re.sub(r"\D", "", num_str)
    return digits


def sold_count_from_text(text: str) -> str:
    """Return the sold count digits of a text, supporting both 'Terjual 8' and '1,2RB Terjual'."""
    if not text:
        return ""
    match = SOLD_PATTERN_BEFORE.search(text)
    if match:
        return parse_sold_number(match.group(1), match.group(2))
    match = SOLD_PATTERN_AFTER.search(text)
    if match:
        return parse_sold_number(match.group(1), match.group(2))
    return ""


def find_sold_count(soup: BeautifulSoup) -> str:
    """Return the number of sold items of the page."""
    for text_node in soup.find_all(string=True):
        value = str(text_node).strip()
        if not value or len(value) > RATING_TEXT_LIMIT:
            continue
        digits = sold_count_from_text(value)
        if digits:
            return digits
    return ""


def clean_image_url(url: str) -> str:
    """Return an image URL, or an empty string when it is not a product picture."""
    value = url.strip()
    if not value:
        return ""
    lowered = value.lower()
    for part in BAD_IMAGE_PARTS:
        if part in lowered:
            return ""
    return value


def find_generic_prices(soup: BeautifulSoup) -> List[str]:
    """Return plausible product prices found in short 'Rp ...' texts, skipping discounts/vouchers."""
    prices: List[str] = []
    for text_node in soup.find_all(string=True):
        parent = text_node.parent
        if parent is not None:
            skip = False
            for ancestor in [parent] + list(parent.parents):
                if getattr(ancestor, "name", "") in ("del", "s", "nav", "header", "footer"):
                    skip = True
                    break
            if skip:
                continue
        value = clean_whitespace(str(text_node))
        if not value or len(value) > 60:
            continue
        if not re.match(r"^Rp\s*\d", value, re.IGNORECASE):
            continue
        if PRICE_NOISE_PATTERN.search(value):
            continue
        prices.extend(normalize_prices(value))
    return prices


def text_without_discounts(element: Any) -> str:
    """Return the text of an element without original or struck-through prices."""
    if element is None:
        return ""
    parts: List[str] = []
    for text_node in element.find_all(string=True):
        parent = text_node.parent
        if parent is None:
            continue
        skip = False
        for ancestor in [parent] + list(parent.parents):
            name = getattr(ancestor, "name", "")
            if name in ("del", "s"):
                skip = True
                break
            testid = ""
            if hasattr(ancestor, "get"):
                value = ancestor.get("data-testid")
                if isinstance(value, str):
                    testid = value.lower()
            if testid == "lblpdpdetailoriginalprice" or "originalprice" in testid:
                skip = True
                break
        if skip:
            continue
        text = str(text_node).strip()
        if text:
            parts.append(text)
    return clean_whitespace(" ".join(parts))


def strict_prices_from_text(text: str) -> List[str]:
    """Return plausible prices from a variant label, ignoring size labels."""
    if not text:
        return []
    if re.search(r"(?:Rp|IDR)", text, re.IGNORECASE):
        return normalize_prices(text)
    prices: List[str] = []
    for match in re.finditer(r"\d[\d.,]*", text):
        token = match.group(0)
        digits = digits_from_number(token)
        if not digits:
            continue
        has_separator = "." in token or "," in token
        if len(digits) < 4:
            continue
        if not has_separator and len(digits) < 5:
            continue
        suffix = text[match.end():match.end() + 3].strip().lower()
        if suffix.startswith(("gb", "tb", "mb", "ml", "gr", "kg", "mm", "cm", "pcs")):
            continue
        prices.append(digits)
    return prices


def element_multiline_text(element: Any) -> str:
    """Extract clean multiline text from a BeautifulSoup element."""
    if element is None:
        return ""
    for br in element.find_all("br"):
        br.replace_with("\n")
    for block in element.find_all(["p", "div", "li", "tr"]):
        block.insert_before("\n")
        block.insert_after("\n")
    return clean_multiline(element.get_text("", strip=False))


def read_page_text(page: Page) -> str:
    """Return the page title and the visible body text."""
    parts: List[str] = []
    try:
        parts.append(page.title())
    except PlaywrightError:
        pass
    try:
        parts.append(page.inner_text("body", timeout=5000))
    except PlaywrightError:
        pass
    return " ".join(parts)


def is_captcha(page_text: str, url: str) -> bool:
    """Return True when the page shows a captcha or a security check."""
    haystack = (page_text + " " + url).lower()
    for marker in CAPTCHA_MARKERS:
        if marker in haystack:
            return True
    return False


def is_login_wall(page_text: str, title: str, url: str = "") -> bool:
    """Return True when the page shows a login wall instead of the product."""
    lowered_url = url.lower()
    if "/buyer/login" in lowered_url or "/accounts/login" in lowered_url:
        return True
    haystack = page_text.lower()
    if "masuk diperlukan" in haystack:
        return True
    if title:
        return False
    for marker in LOGIN_MARKERS:
        if marker in haystack:
            return True
    return False


def is_region_block(page_text: str) -> bool:
    """Return True when the marketplace refuses to show the product for this region."""
    haystack = page_text.lower()
    for marker in REGION_MARKERS:
        if marker in haystack:
            return True
    return False


def build_row(result: ScrapeResult) -> Dict[str, str]:
    """Return the full output row. The caller fills the identity columns."""
    row: Dict[str, str] = {column: "" for column in OUTPUT_COLUMNS}
    row["marketplace"] = result.marketplace
    row["vendor_name"] = result.vendor_name
    row["price_idr"] = result.price_min_idr
    row["price_max_idr"] = result.price_max_idr
    row["affiliate_url"] = result.affiliate_url
    row["source_url"] = result.source_url
    row["external_id"] = result.external_id
    row["seller_title"] = result.seller_title
    row["product_rating"] = result.product_rating
    row["sold_count"] = result.sold_count
    row["store_rating"] = result.store_rating
    row["short_description"] = result.short_description
    row["description"] = result.description
    row["image_url"] = result.image_url
    row["notes"] = result.notes
    return row


def clean_cell(value: Any) -> str:
    """Return a spreadsheet cell as a trimmed string."""
    if value is None:
        return ""
    try:
        if pd.isna(value):
            return ""
    except (TypeError, ValueError):
        pass
    return str(value).strip()


def load_targets(path: Path) -> List[Dict[str, str]]:
    """Read the target URLs from a CSV or XLSX file, keeping the input order."""
    if path.suffix.lower() in (".xlsx", ".xls"):
        frame = pd.read_excel(path, dtype=str)
    else:
        frame = pd.read_csv(path, dtype=str)

    frame.columns = [str(column).strip() for column in frame.columns]
    has_url_column = "url" in frame.columns
    has_affiliate_column = "affiliate_url" in frame.columns
    if not has_url_column and not has_affiliate_column:
        raise ValueError("the targets file must contain a 'url' or 'affiliate_url' column")

    targets: List[Dict[str, str]] = []
    for record in frame.to_dict("records"):
        affiliate_url = clean_cell(record.get("affiliate_url"))
        url = clean_cell(record.get("url"))
        if not url:
            url = affiliate_url
        if not url:
            continue
        target = {
            "url": url,
            "affiliate_url": affiliate_url,
        }
        for column in TARGET_METADATA_COLUMNS:
            target[column] = clean_cell(record.get(column))
        target["name"] = clean_cell(record.get("name"))
        targets.append(target)
    return targets


def write_csv(rows: List[Dict[str, str]], path: Path) -> None:
    """Write the rows to a CSV file with every value quoted."""
    path.parent.mkdir(parents=True, exist_ok=True)
    with path.open("w", encoding="utf-8", newline="") as handle:
        writer = csv.DictWriter(handle, fieldnames=OUTPUT_COLUMNS, quoting=csv.QUOTE_ALL)
        writer.writeheader()
        for row in rows:
            writer.writerow(row)


def write_xlsx(rows: List[Dict[str, str]], path: Path) -> bool:
    """Write the rows to an XLSX file. Returns False when openpyxl could not write it."""
    try:
        from openpyxl import Workbook
        from openpyxl.styles import Font
        from openpyxl.utils import get_column_letter
    except ImportError:
        print("Warning: openpyxl is not installed, only the CSV file was written.")
        return False

    try:
        workbook = Workbook()
        sheet = workbook.active
        sheet.title = "products"
        sheet.append(OUTPUT_COLUMNS)
        for cell in sheet[1]:
            cell.font = Font(bold=True)
        for row in rows:
            sheet.append([row[column] for column in OUTPUT_COLUMNS])
        sheet.freeze_panes = "A2"
        for index, column in enumerate(OUTPUT_COLUMNS, start=1):
            width = XLSX_COLUMN_WIDTHS.get(column, 18)
            sheet.column_dimensions[get_column_letter(index)].width = width
        path.parent.mkdir(parents=True, exist_ok=True)
        workbook.save(path)
    except Exception as error:
        print("Warning: could not write {0}: {1}. Only the CSV file was written.".format(path, error))
        return False
    return True


def dated_output_prefix(prefix: str) -> str:
    """Return the output prefix with the date of today added, e.g. 'products_2026-11-13'."""
    return "{0}_{1}".format(prefix, date.today().strftime("%Y-%m-%d"))




def empty_fields() -> Dict[str, str]:
    """Return the empty extraction field map used by every worker."""
    return {
        "title": "",
        "price_min": "",
        "price_max": "",
        "image": "",
        "short_description": "",
        "description": "",
        "vendor": "",
        "product_rating": "",
        "sold_count": "",
        "store_rating": "",
    }


def is_unavailable_listing(page_text: str, soup: BeautifulSoup, title: str = "") -> bool:
    """Return True when the page says that the listing is closed or out of stock."""
    haystack = page_text.lower()
    for marker in UNAVAILABLE_MARKERS:
        if marker in haystack:
            return True

    for node in soup.select(
        "[class*='out-of-stock' i], [class*='outofstock' i], [class*='sold-out' i], [class*='soldout' i], "
        "[data-testid*='out-of-stock' i], [data-testid*='soldout' i]"
    ):
        text = soup_text(node)
        if text and len(text) < 80:
            return True

    for button in soup.find_all("button"):
        disabled = button.has_attr("disabled")
        if not disabled:
            aria_disabled = button.get("aria-disabled")
            if isinstance(aria_disabled, str) and aria_disabled.lower() in ("true", "1", "yes"):
                disabled = True
        if disabled:
            text = soup_text(button).lower()
            for word in ("beli", "keranjang", "cart", "checkout", "add to"):
                if word in text:
                    return True
    return False


class BrowserManager:
    """Create and reuse the Playwright browser contexts of the marketplaces."""

    def __init__(self, playwright: Any, headless: bool = False) -> None:
        """Keep the Playwright instance and prepare the browser cache."""
        self._playwright = playwright
        self._headless = headless
        self._browsers: Dict[str, Any] = {}
        self._contexts: Dict[str, Any] = {}

    def close(self) -> None:
        """Close every browser and context that was opened."""
        for context in self._contexts.values():
            try:
                context.close()
            except PlaywrightError:
                pass
        self._contexts.clear()
        for browser in self._browsers.values():
            try:
                browser.close()
            except PlaywrightError:
                pass
        self._browsers.clear()

    def context_for(self, marketplace: str) -> Any:
        """Return the browser context of a marketplace, creating it once."""
        if marketplace in self._contexts:
            return self._contexts[marketplace]

        if marketplace in PROFILE_FOLDERS:
            context = self._playwright.chromium.launch_persistent_context(
                user_data_dir=str(profile_dir(PROFILE_FOLDERS[marketplace])),
                headless=self._headless,
                viewport={"width": 1440, "height": 900},
                locale="id-ID",
                args=CHROMIUM_ARGS,
            )
        else:
            browser = self._playwright.chromium.launch(headless=self._headless, args=CHROMIUM_ARGS)
            self._browsers[marketplace] = browser
            context = browser.new_context(
                viewport={"width": 1440, "height": 900},
                locale="id-ID",
            )

        self._contexts[marketplace] = context
        return context
