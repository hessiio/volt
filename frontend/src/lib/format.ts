const usd = new Intl.NumberFormat('en-US', {
  style: 'currency',
  currency: 'USD',
  minimumFractionDigits: 2,
})

const usdWhole = new Intl.NumberFormat('en-US', {
  style: 'currency',
  currency: 'USD',
  minimumFractionDigits: 0,
})

/** "$249" for whole-dollar prices, "$249.50" otherwise. */
export function formatPrice(cents: number): string {
  return cents % 100 === 0
    ? usdWhole.format(cents / 100)
    : usd.format(cents / 100)
}

/** Always two decimals, used for line items and totals: "$249.00". */
export function formatMoney(cents: number): string {
  return usd.format(cents / 100)
}
