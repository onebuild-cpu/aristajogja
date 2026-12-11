"""Scrape Indonesian marketplace product pages into the GudangPC import CSV.

This is the single command line entry point. It reads a targets file, opens
each product URL in a real Chromium browser and dispatches the page to the
matching worker in ``scraper_<marketplace>.py``.

The script never touches the database. Identity columns (product_slug, name,
category_slug, brand_slug, vendor_slug, marketplace) are preserved if present
in the targets file, or left empty for a human to fill in before running the
importer.
"""

from __future__ import annotations

import argparse
import random
import sys
import time
from pathlib import Path
from typing import Any, Dict, List, Optional

import scraper_blibli
import scraper_lazada
import scraper_shopee
import scraper_tiktok
import scraper_tokopedia
from scraper_common import *  # noqa: F401,F403

WORKERS: Dict[str, Any] = {
    scraper_blibli.MARKETPLACE: scraper_blibli,
    scraper_lazada.MARKETPLACE: scraper_lazada,
    scraper_shopee.MARKETPLACE: scraper_shopee,
    scraper_tiktok.MARKETPLACE: scraper_tiktok,
    scraper_tokopedia.MARKETPLACE: scraper_tokopedia,
}

STEALTH_MARKETPLACES = ("blibli", "lazada", "shopee", "tiktok", "tokopedia")


class Scraper:
    """Scrapes marketplace product pages with Playwright."""

    def __init__(self, playwright: Any, headless: bool = False) -> None:
        """Keep the Playwright instance and prepare the browser manager."""
        self._browser = BrowserManager(playwright, headless)

    def close(self) -> None:
        """Close every browser and context that was opened."""
        self._browser.close()

    def scrape(self, url: str, affiliate_url: str, marketplace_hint: str = "") -> ScrapeResult:
        """Scrape one product URL and return the filled row."""
        result = ScrapeResult()
        result.affiliate_url = affiliate_url
        result.source_url = url

        initial = detect_marketplace(url)
        if not initial:
            initial = marketplace_hint.strip().lower()
        result.marketplace = initial

        if initial and initial not in WORKERS:
            result.notes = "error:unsupported_marketplace"
            return result

        mode = initial
        if not mode:
            mode = "lazada"

        page = None
        try:
            context = self._browser.context_for(mode)
            page = context.new_page()
            if mode in STEALTH_MARKETPLACES:
                apply_stealth(page)
            self._scrape_page(page, url, result)
        except Exception as error:
            if not result.notes:
                result.notes = "error:" + short_reason(error)
        finally:
            if page is not None:
                try:
                    page.close()
                except PlaywrightError:
                    pass

        return result

    def _scrape_page(self, page: Page, url: str, result: ScrapeResult) -> None:
        """Open the URL, wait for the page and fill the result with the page data."""
        response = None
        try:
            response = page.goto(url, wait_until="domcontentloaded", timeout=GOTO_TIMEOUT_MS)
        except PlaywrightTimeoutError:
            result.notes = "timeout"
        except PlaywrightError as error:
            result.notes = "error:" + short_reason(error)

        status = 0
        if response is not None:
            try:
                status = int(response.status)
            except (TypeError, ValueError):
                status = 0

        final_url = url
        try:
            final_url = page.url
        except PlaywrightError:
            pass

        source_url = final_url.strip()
        if not source_url.startswith("http://") and not source_url.startswith("https://"):
            source_url = url
        result.source_url = source_url

        marketplace = detect_marketplace(final_url)
        if not marketplace:
            marketplace = result.marketplace
        result.marketplace = marketplace
        result.external_id = external_id_from_url(marketplace, final_url)

        worker = WORKERS.get(marketplace)
        if worker is None:
            if not result.notes:
                result.notes = "error:unsupported_marketplace"
            return

        if status in (404, 410):
            result.notes = OUT_OF_STOCK_NOTE
            result.price_min_idr = "0"
            result.price_max_idr = "0"
            return

        page_text = read_page_text(page)

        if is_region_block(page_text):
            result.notes = "error:region_not_available"
            return

        try:
            page.wait_for_selector(worker.READY_SELECTOR, timeout=READY_TIMEOUT_MS)
        except PlaywrightTimeoutError:
            if not result.notes:
                result.notes = "timeout"
        except PlaywrightError:
            if not result.notes:
                result.notes = "timeout"

        page.wait_for_timeout(SETTLE_TIMEOUT_MS)

        html = page.content()
        soup = BeautifulSoup(html, "lxml")
        fields = worker.extract_fields(soup, page, final_url)
        page_text = read_page_text(page)

        if result.notes in ("", "timeout"):
            if is_captcha(page_text, final_url):
                result.notes = "blocked_captcha"
            elif is_login_wall(page_text, fields.get("title", ""), final_url):
                result.notes = "blocked_login"
            elif is_unavailable_listing(page_text, soup, fields.get("title", "")):
                result.notes = OUT_OF_STOCK_NOTE

        if result.notes == "timeout" and fields["title"]:
            result.notes = ""

        if not result.notes:
            if fields["title"] and fields["price_min"]:
                result.notes = "ok"
            else:
                result.notes = "partial"

        if result.notes == OUT_OF_STOCK_NOTE:
            result.price_min_idr = "0"
            result.price_max_idr = "0"
            result.notes = OUT_OF_STOCK_NOTE

        if result.notes == "partial" and (fields["title"] == "" or fields["price_min"] == ""):
            try:
                (SCRIPT_DIR / "debug_{0}.html".format(marketplace)).write_text(html, encoding="utf-8")
            except OSError:
                pass

        result.seller_title = fields["title"]
        if result.notes != OUT_OF_STOCK_NOTE:
            result.price_min_idr = fields["price_min"]
            result.price_max_idr = fields["price_max"]
        result.vendor_name = fields["vendor"]
        result.product_rating = fields["product_rating"]
        result.sold_count = fields["sold_count"]
        result.store_rating = fields["store_rating"]
        result.short_description = fields["short_description"]
        result.description = fields["description"]
        result.image_url = fields["image"]


def run_scrape(targets: List[Dict[str, str]]) -> List[Dict[str, str]]:
    """Scrape every target and return the output rows in the input order."""
    rows: List[Dict[str, str]] = []
    total = len(targets)
    with sync_playwright() as playwright:
        scraper = Scraper(playwright)
        try:
            for index, target in enumerate(targets, start=1):
                target_url = target.get("url", "")
                if not target_url:
                    target_url = target.get("affiliate_url", "")
                affiliate_url = target.get("affiliate_url", "")
                marketplace = target.get("marketplace", "")
                result = scraper.scrape(target_url, affiliate_url, marketplace)
                row = build_row(result)
                for column in TARGET_METADATA_COLUMNS:
                    if target.get(column):
                        row[column] = target[column]
                if not row.get("name"):
                    row["name"] = clean_product_name(result.seller_title)
                if not row.get("product_slug"):
                    row["product_slug"] = slugify(row.get("name", ""))
                    if not row["product_slug"]:
                        marketplace_value = row.get("marketplace", "")
                        if not marketplace_value:
                            marketplace_value = result.marketplace
                        external_id = result.external_id
                        row["product_slug"] = slugify(marketplace_value + "-" + external_id)
                rows.append(row)
                print("{0}/{1} {2} {3} {4}".format(index, total, result.marketplace, result.notes, target_url))
                if index < total:
                    time.sleep(random.uniform(SLEEP_MIN_SECONDS, SLEEP_MAX_SECONDS))
        finally:
            scraper.close()
    return rows


def run_login(site: str) -> int:
    """Open a visible browser so the user can log in, then keep the profile."""
    home = LOGIN_URLS[site]
    folder = profile_dir(PROFILE_FOLDERS[site])
    folder.mkdir(parents=True, exist_ok=True)

    print("Opening {0} in a visible browser window.".format(home))
    print("Log in inside that window, then come back here and press Enter to save the profile.")

    with sync_playwright() as playwright:
        context = playwright.chromium.launch_persistent_context(
            user_data_dir=str(folder),
            headless=False,
            viewport={"width": 1440, "height": 900},
            locale="id-ID",
            args=CHROMIUM_ARGS,
        )
        page = context.pages[0] if context.pages else context.new_page()
        try:
            page.goto(home, wait_until="domcontentloaded", timeout=GOTO_TIMEOUT_MS)
        except PlaywrightError as error:
            print("Warning: {0}".format(short_reason(error)), file=sys.stderr)
        try:
            input("Press Enter here after you finished logging in... ")
        except (EOFError, KeyboardInterrupt):
            pass
        context.close()

    print("Profile saved in {0}".format(folder))
    return 0


def parse_args(argv: Optional[List[str]] = None) -> argparse.Namespace:
    """Parse the command line arguments."""
    parser = argparse.ArgumentParser(
        description="Scrape marketplace product pages into the GudangPC import CSV."
    )
    parser.add_argument(
        "--targets",
        help="Path of the targets file (.csv or .xlsx). It must have a 'url' column.",
    )
    parser.add_argument(
        "--out",
        default="products",
        help="Output prefix. The date of today is added to it and the files are written in the "
        "folder where you run the command (default: products).",
    )
    parser.add_argument(
        "--login",
        choices=sorted(LOGIN_URLS),
        help="Open a visible browser to log in and save the profile, then exit.",
    )
    args = parser.parse_args(argv)
    args.out = dated_output_prefix(args.out)
    return args


def main(argv: Optional[List[str]] = None) -> int:
    """Run the scraper and return the exit code of the process."""
    args = parse_args(argv)

    if args.login:
        return run_login(args.login)

    if not args.targets:
        print("Error: --targets is required.", file=sys.stderr)
        return 1

    targets_path = Path(args.targets)
    if not targets_path.is_file():
        print("Error: targets file not found: {0}".format(targets_path), file=sys.stderr)
        return 1

    try:
        targets = load_targets(targets_path)
    except Exception as error:
        print("Error: could not read {0}: {1}".format(targets_path, error), file=sys.stderr)
        return 1

    if not targets:
        print("Error: the targets file has no rows.", file=sys.stderr)
        return 1

    rows = run_scrape(targets)

    prefix = Path(args.out)
    if not prefix.is_absolute():
        prefix = Path.cwd() / prefix

    csv_path = Path(str(prefix) + ".csv")
    xlsx_path = Path(str(prefix) + ".xlsx")

    write_csv(rows, csv_path)
    write_xlsx(rows, xlsx_path)

    print("Wrote {0} and {1}".format(csv_path, xlsx_path))
    return 0


if __name__ == "__main__":
    sys.exit(main())
