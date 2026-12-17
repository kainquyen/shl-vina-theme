<dialog id="product-search-dialog" aria-labelledby="product-search-title" aria-describedby="product-search-description"
	class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-lg overflow-auto overscroll-contain
		rounded-card bg-transparent p-0 text-ink backdrop:bg-ink/50 backdrop:backdrop-blur-sm" data-lenis-prevent>
	<div class="border border-rule bg-surface p-5 sm:p-8">
		<div class="mb-5 flex items-center justify-between gap-4">
			<h2 id="product-search-title" class="font-serif text-card font-medium">Search products</h2>
			<form method="dialog">
				<button type="submit" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full border
					border-rule text-2xl leading-none hover:bg-panel" aria-label="Close product search">
					<svg class="lucide lucide-x shrink-0 size-5"
						xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
						stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M18 6 6 18" />
						<path d="m6 6 12 12" />
					</svg>
				</button>
			</form>
		</div>
		<label class="sr-only" for="product-search-query">Product name</label>
		<input id="product-search-query" type="search" autofocus autocomplete="off"
			class="min-h-12 w-full rounded-card border border-rule bg-white px-4 py-2.5 text-base placeholder:text-muted
				focus-visible:border-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink"
			placeholder="Enter a product name">
		<p id="product-search-description" class="mt-3 text-sm text-muted">Product search will be available soon.</p>
	</div>
</dialog>
