import React, { useEffect, useState } from "react";
import ReactDOM from "react-dom/client";
import axios from "axios";

function App() {
  const [products, setProducts] = useState([]);
  const [cart, setCart] = useState([]);
  const [loading, setLoading] = useState(false);

  // ambil daftar produk dari backend Laravel
  useEffect(() => {
    axios.get("/api/products").then((res) => {
      setProducts(res.data);
    });
  }, []);

  // tambah ke keranjang
  const addToCart = (product) => {
    const exists = cart.find((item) => item.id === product.id);
    if (exists) {
      setCart(
        cart.map((item) =>
          item.id === product.id ? { ...item, qty: item.qty + 1 } : item
        )
      );
    } else {
      setCart([...cart, { ...product, qty: 1 }]);
    }
  };

  // hapus dari keranjang
  const removeFromCart = (id) => {
    setCart(cart.filter((item) => item.id !== id));
  };

  // hitung total
  const total = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

  // checkout simpan ke Laravel
  const handleCheckout = async () => {
    setLoading(true);
    try {
      await axios.post("/api/sales", {
        items: cart.map((c) => ({
          product_id: c.id,
          qty: c.qty,
        })),
      });
      alert("Transaksi berhasil ✅");
      setCart([]);
    } catch (err) {
      alert("Gagal: " + err.response?.data?.message || err.message);
    }
    setLoading(false);
  };

  return (
    <div className="min-h-screen bg-gray-100 p-6 flex flex-col md:flex-row gap-6">
      {/* Produk */}
      <div className="w-full md:w-2/3 bg-white p-4 rounded-2xl shadow">
        <h2 className="text-xl font-bold mb-4">Daftar Produk</h2>
        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
          {products.map((p) => (
            <div
              key={p.id}
              className="border rounded-lg p-3 hover:shadow cursor-pointer"
              onClick={() => addToCart(p)}
            >
              <h3 className="font-semibold">{p.name}</h3>
              <p className="text-gray-600">Rp{p.price.toLocaleString()}</p>
              <p className="text-sm text-gray-500">Stok: {p.stock}</p>
            </div>
          ))}
        </div>
      </div>

      {/* Keranjang */}
      <div className="w-full md:w-1/3 bg-white p-4 rounded-2xl shadow flex flex-col">
        <h2 className="text-xl font-bold mb-4">Keranjang</h2>
        <div className="flex-1 overflow-y-auto">
          {cart.length === 0 ? (
            <p className="text-gray-500">Keranjang kosong</p>
          ) : (
            cart.map((item) => (
              <div
                key={item.id}
                className="flex justify-between items-center border-b py-2"
              >
                <div>
                  <p className="font-medium">{item.name}</p>
                  <p className="text-sm text-gray-500">
                    {item.qty} x Rp{item.price.toLocaleString()}
                  </p>
                </div>
                <button
                  onClick={() => removeFromCart(item.id)}
                  className="text-red-500 hover:text-red-700"
                >
                  Hapus
                </button>
              </div>
            ))
          )}
        </div>
        <div className="mt-4">
          <h3 className="font-bold text-lg">
            Total: Rp{total.toLocaleString()}
          </h3>
          <button
            onClick={handleCheckout}
            disabled={loading || cart.length === 0}
            className="mt-3 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 disabled:opacity-50"
          >
            {loading ? "Memproses..." : "Checkout"}
          </button>
        </div>
      </div>
    </div>
  );
}

ReactDOM.createRoot(document.getElementById("app")).render(<App />);
