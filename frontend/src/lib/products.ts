import { request } from '@/lib/http'
import type { Product } from '@/types'

export async function fetchProducts(
  params: { category?: string; q?: string } = {},
): Promise<Product[]> {
  const { data } = await request<{ data: Product[] }>('/products', {
    query: params,
  })
  return data
}

export async function fetchProduct(slug: string): Promise<Product> {
  const { data } = await request<{ data: Product }>(
    `/products/${encodeURIComponent(slug)}`,
  )
  return data
}
