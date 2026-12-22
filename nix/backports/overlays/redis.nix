final: prev: {
  redis = prev.redis.overrideAttrs (
    finalAttrs: prevAttrs: {
      version = "7.2.11";
      src = final.fetchFromGitHub {
        owner = "redis";
        repo = "redis";
        rev = finalAttrs.version;
        hash = "sha256-RwHJQ6gzgOHYUoffb4BJFLeQjWS4gzv2D08s1jE5BtQ=";
      };
    }
  );
}
