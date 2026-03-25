export interface Category {
  id: number;
  name: string;
  parent_id: number | null;
  children: Category[];
}

export interface Product {
  id: number;
  name: string;
  content: string;
  price: string;
  in_stock: boolean;
  category?: Category | null;
}

export interface PaginatedMeta {
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
}

export interface ProductAggregates {
  in_stock_count: number;
  in_stock_total_price: string;
}
