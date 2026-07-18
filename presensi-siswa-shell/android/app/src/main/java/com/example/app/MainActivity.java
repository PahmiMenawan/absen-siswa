package com.example.app;

import android.content.SharedPreferences;
import android.os.Bundle;
import android.webkit.WebView;
import com.getcapacitor.BridgeActivity;

public class MainActivity extends BridgeActivity {

    @Override
    public void onCreate(Bundle savedInstanceState) {
        WebView.setWebContentsDebuggingEnabled(true);
        registerPlugin(NativeNavPlugin.class);
        super.onCreate(savedInstanceState);

        if (savedInstanceState == null) {
            SharedPreferences prefs = getSharedPreferences("CapacitorStorage", MODE_PRIVATE);
            String savedUrl = prefs.getString("server_url", null);

            if (savedUrl != null && !savedUrl.isEmpty()) {
                String target = savedUrl.replaceAll("/+$", "") + "/login/siswa";
                getBridge().getWebView().loadUrl(target);
            }
        }
    }
}