// import axios from "axios"

// export const getProducts = async () => {
//   return await axios.get("/api/products")
// }
import axios from "axios"

export const getProducts = () => axios.get("/api/products")

export const createProduct = (data) =>
  axios.post("/api/products", data)

export const updateProduct = (id, data) =>
  axios.put(`/api/products/${id}`, data)

export const deleteProduct = (id) =>
  axios.delete(`/api/products/${id}`)