export interface ProductColor {
  name: string
  hex: string
}

export interface ProductFeature {
  title: string
  text: string
}

export interface Product {
  id: number
  slug: string
  name: string
  category: string
  description: string
  price_cents: number
  image_url: string
  gallery: string[]
  local_image_url: string
  local_gallery: string[]
  colors: ProductColor[]
  features: ProductFeature[]
}

export interface User {
  id: number
  name: string
  email: string
}

export interface CartItem {
  id: number
  color: string
  quantity: number
  line_total_cents: number
  product: Product
}

export interface CartPayload {
  data: CartItem[]
  meta: {
    count: number
    total_cents: number
  }
}

export interface AuthPayload {
  user: User
  token: string
}

export interface OrderPayload {
  data: {
    id: number
    total_cents: number
  }
}
