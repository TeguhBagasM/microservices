const express = require("express");
const mysql = require("mysql2");
const cors = require("cors");
require("dotenv").config();

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(express.json());

// Database connection
const db = mysql.createConnection({
  host: process.env.DB_HOST,
  user: process.env.DB_USER,
  password: process.env.DB_PASSWORD,
  database: process.env.DB_NAME,
});

db.connect((err) => {
  if (err) {
    console.error("Database connection failed:", err);
    return;
  }
  console.log("Connected to MySQL database");
});

// Routes

// GET all quotes
app.get("/api/quotes", (req, res) => {
  const query = "SELECT * FROM quotes ORDER BY created_at DESC";

  db.query(query, (err, results) => {
    if (err) {
      return res.status(500).json({
        success: false,
        message: "Error fetching quotes",
        error: err.message,
      });
    }

    res.json({
      success: true,
      message: "Quotes retrieved successfully",
      data: results,
    });
  });
});

// GET quote by ID
app.get("/api/quotes/:id", (req, res) => {
  const { id } = req.params;
  const query = "SELECT * FROM quotes WHERE id = ?";

  db.query(query, [id], (err, results) => {
    if (err) {
      return res.status(500).json({
        success: false,
        message: "Error fetching quote",
        error: err.message,
      });
    }

    if (results.length === 0) {
      return res.status(404).json({
        success: false,
        message: "Quote not found",
      });
    }

    res.json({
      success: true,
      message: "Quote retrieved successfully",
      data: results[0],
    });
  });
});

// POST new quote
app.post("/api/quotes", (req, res) => {
  const { author, text, category } = req.body;

  if (!author || !text) {
    return res.status(400).json({
      success: false,
      message: "Author and text are required",
    });
  }

  const query = "INSERT INTO quotes (author, text, category) VALUES (?, ?, ?)";

  db.query(query, [author, text, category || "general"], (err, result) => {
    if (err) {
      return res.status(500).json({
        success: false,
        message: "Error creating quote",
        error: err.message,
      });
    }

    res.status(201).json({
      success: true,
      message: "Quote created successfully",
      data: {
        id: result.insertId,
        author,
        text,
        category: category || "general",
      },
    });
  });
});

// PUT update quote
app.put("/api/quotes/:id", (req, res) => {
  const { id } = req.params;
  const { author, text, category } = req.body;

  if (!author || !text) {
    return res.status(400).json({
      success: false,
      message: "Author and text are required",
    });
  }

  const query = "UPDATE quotes SET author = ?, text = ?, category = ? WHERE id = ?";

  db.query(query, [author, text, category || "general", id], (err, result) => {
    if (err) {
      return res.status(500).json({
        success: false,
        message: "Error updating quote",
        error: err.message,
      });
    }

    if (result.affectedRows === 0) {
      return res.status(404).json({
        success: false,
        message: "Quote not found",
      });
    }

    res.json({
      success: true,
      message: "Quote updated successfully",
    });
  });
});

// DELETE quote
app.delete("/api/quotes/:id", (req, res) => {
  const { id } = req.params;
  const query = "DELETE FROM quotes WHERE id = ?";

  db.query(query, [id], (err, result) => {
    if (err) {
      return res.status(500).json({
        success: false,
        message: "Error deleting quote",
        error: err.message,
      });
    }

    if (result.affectedRows === 0) {
      return res.status(404).json({
        success: false,
        message: "Quote not found",
      });
    }

    res.json({
      success: true,
      message: "Quote deleted successfully",
    });
  });
});

// Start server
app.listen(PORT, () => {
  console.log(`Server running on port ${PORT}`);
});
